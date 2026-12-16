<?php

namespace Xentixar\FilamentContent\Tests;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Testing\TestResponse;
use Laravel\Mcp\Facades\Mcp;
use Laravel\Mcp\Server\McpServiceProvider;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;
use Laravel\Sanctum\SanctumServiceProvider;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Xentixar\FilamentContent\Filament\Pages\McpTokens;
use Xentixar\FilamentContent\Mcp\TokenManager;

class McpTokenTest extends TestCase
{
    protected $enablesPackageDiscoveries = true;

    protected function setUp(): void
    {
        if (! class_exists(Mcp::class) || ! class_exists(Sanctum::class)) {
            $this->markTestSkipped('Install Laravel MCP and Sanctum for MCP token management tests.');
        }

        parent::setUp();

        Gate::define('filament-content.mcp.read', fn (): bool => true);
        Gate::define('filament-content.mcp.write', fn (): bool => true);
    }

    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), SanctumServiceProvider::class, McpServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set([
            'auth.providers.users.model' => McpTokenUser::class,
            'filament-content.modules.mcp' => true,
            'filament-content.mcp.write' => true,
            'filament-content.mcp.tokens.cli' => true,
        ]);
    }

    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();
        $this->loadMigrationsFrom(dirname((new \ReflectionClass(Sanctum::class))->getFileName(), 2).'/database/migrations');
    }

    public static function expirations(): array
    {
        return [
            ['1m', '2026-02-28'],
            ['3m', '2026-04-30'],
            ['12m', '2027-01-31'],
            ['never', null],
        ];
    }

    #[DataProvider('expirations')]
    public function test_cli_issues_each_expiration_and_lists_without_the_secret(string $expiration, ?string $date): void
    {
        $this->travelTo(now()->setDate(2026, 1, 31)->setTime(12, 0));
        $owner = McpTokenUser::query()->create(['name' => 'Editor']);

        $this->assertSame(0, Artisan::call('filament-content:mcp-token:create', [
            'user' => (string) $owner->getKey(),
            'name' => 'Codex test',
            '--expires' => $expiration,
            '--plain' => true,
        ]));
        $secret = trim(Artisan::output());
        $token = PersonalAccessToken::findToken($secret);

        $this->assertNotNull($token);
        $this->assertSame($date, $token->expires_at?->toDateString());
        $this->assertSame([TokenManager::READ], $token->abilities);

        $this->artisan('filament-content:mcp-token:list')
            ->expectsOutputToContain('Codex test')
            ->doesntExpectOutputToContain($secret)
            ->assertSuccessful();
    }

    public function test_read_only_tokens_cannot_write_and_revocation_takes_effect_on_the_endpoint(): void
    {
        $owner = McpTokenUser::query()->create(['name' => 'Editor']);
        $unrelated = $owner->createToken('Other API', ['*']);
        $manager = app(TokenManager::class);
        $reader = $manager->issue((string) $owner->getKey(), 'Reader', '3m', write: false);
        $writer = $manager->issue((string) $owner->getKey(), 'Writer', '3m', write: true);
        $wildcardReader = $owner->createToken('MCP read and wildcard', [TokenManager::READ, '*']);

        $this->callTool($unrelated->plainTextToken, 'describe_content')->assertUnauthorized();
        $this->callTool($wildcardReader->plainTextToken, 'save_author', ['name' => 'Wildcard'])
            ->assertJsonPath('result.isError', true);
        $this->callTool($reader->plainTextToken, 'describe_content')
            ->assertJsonPath('result.structuredContent.collections.0.writable', false);
        $this->callTool($reader->plainTextToken, 'save_author', ['name' => 'Read only'])
            ->assertJsonPath('result.isError', true);
        $this->callTool($writer->plainTextToken, 'save_author', ['name' => 'Allowed'])
            ->assertJsonPath('result.structuredContent.record.name', 'Allowed');

        $this->artisan('filament-content:mcp-token:revoke', ['id' => (string) $unrelated->accessToken->getKey()])
            ->assertFailed();
        $this->assertNotNull(PersonalAccessToken::findToken($unrelated->plainTextToken));

        $this->artisan('filament-content:mcp-token:revoke', ['id' => (string) $writer->accessToken->getKey()])
            ->assertSuccessful();
        $this->callTool($writer->plainTextToken, 'describe_content')->assertUnauthorized();
    }

    public function test_global_sanctum_cap_also_limits_a_token_with_no_per_token_expiration(): void
    {
        config(['sanctum.expiration' => 60]);
        $this->travelTo(now()->startOfMinute());
        $owner = McpTokenUser::query()->create(['name' => 'Editor']);
        $manager = app(TokenManager::class);
        $token = $manager->issue((string) $owner->getKey(), 'Limited', 'never', write: false);

        $this->assertNull($token->accessToken->expires_at);
        $this->assertEquals(now()->addHour(), $manager->effectiveExpiration($token->accessToken));
        $this->callTool($token->plainTextToken, 'describe_content')->assertOk();
        $this->travel(61)->minutes();
        $this->callTool($token->plainTextToken, 'describe_content')->assertUnauthorized();
    }

    public function test_dashboard_requires_permission_and_only_dispatches_the_plaintext_on_creation(): void
    {
        config(['filament-content.mcp.tokens.dashboard' => true]);
        $panel = Panel::make()->id('tokens-test')->path('admin');
        Filament::registerPanel($panel);
        Filament::setCurrentPanel($panel);
        Filament::bootCurrentPanel();

        $owner = McpTokenUser::query()->create(['name' => 'Editor']);
        $this->actingAs($owner, 'web');
        Livewire::test(McpTokens::class)->assertForbidden();

        Gate::define('filament-content.mcp.manage-tokens', fn (): bool => true);
        $codexUser = McpTokenUser::query()->create(['name' => 'Codex MCP', 'email' => 'codex@example.test']);
        $this->assertSame([$codexUser->getKey() => 'Codex MCP (codex@example.test)'], app(TokenManager::class)->searchOwners('codex@example'));

        $secret = null;
        $page = Livewire::test(McpTokens::class)
            ->assertOk()
            ->callAction('createToken', data: [
                'name' => 'Dashboard token',
                'owner' => (string) $codexUser->getKey(),
                'expiration' => '3m',
            ])
            ->assertHasNoActionErrors()
            ->assertDispatched('filament-content-mcp-token-issued', function (string $event, array $params) use (&$secret): bool {
                $secret = $params['token'];

                return PersonalAccessToken::findToken($secret) !== null;
            });

        $this->assertNotNull($secret);
        $token = PersonalAccessToken::findToken($secret);
        $this->assertSame($codexUser->getKey(), $token->tokenable_id);
        $page->assertSee('Codex MCP (codex@example.test)')
            ->assertDontSee($secret)
            ->call('$refresh')
            ->assertNotDispatched('filament-content-mcp-token-issued')
            ->assertDontSee($secret)
            ->callTableAction('revoke', $token);
        $this->assertNull(PersonalAccessToken::findToken($secret));
    }

    private function callTool(string $token, string $tool, array $arguments = []): TestResponse
    {
        Auth::forgetGuards();

        return $this->postJson('/mcp/content', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => ['name' => $tool, 'arguments' => (object) $arguments],
        ], [
            'Accept' => 'application/json, text/event-stream',
            'Authorization' => 'Bearer '.$token,
        ]);
    }
}
