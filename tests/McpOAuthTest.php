<?php

namespace Xentixar\FilamentContent\Tests;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Laravel\Mcp\Facades\Mcp;
use Laravel\Mcp\Server\McpServiceProvider;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use Laravel\Passport\PassportServiceProvider;

class McpOAuthTest extends TestCase
{
    protected function setUp(): void
    {
        if (! class_exists(Mcp::class) || ! class_exists(Passport::class)) {
            $this->markTestSkipped('Install Laravel MCP and Passport to run the OAuth integration test.');
        }

        parent::setUp();

        $this->loadMigrationsFrom(dirname((new \ReflectionClass(Passport::class))->getFileName(), 2).'/database/migrations');

        $keys = openssl_pkey_new(['private_key_bits' => 2048]);
        openssl_pkey_export($keys, $private);
        config([
            'passport.private_key' => $private,
            'passport.public_key' => openssl_pkey_get_details($keys)['key'],
        ]);

        Gate::define('filament-content.mcp.read', fn (McpOAuthUser $user): bool => $user->name === 'Editor');
    }

    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), PassportServiceProvider::class, McpServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set([
            'auth.providers.users.model' => McpOAuthUser::class,
            'auth.guards.api' => ['driver' => 'passport', 'provider' => 'users'],
            'filament-content.modules.mcp' => true,
            'filament-content.mcp.oauth' => true,
        ]);
    }

    public function test_passport_discovery_pkce_exchange_and_scope_enforcement(): void
    {
        $this->tools()->assertUnauthorized()
            ->assertHeader('WWW-Authenticate', 'Bearer realm="mcp", resource_metadata="http://localhost/.well-known/oauth-protected-resource/mcp/content"');

        $this->getJson('/.well-known/oauth-protected-resource/mcp/content')->assertOk()
            ->assertJsonPath('resource', 'http://localhost/mcp/content')
            ->assertJsonPath('scopes_supported.0', 'mcp:use');

        $this->getJson('/.well-known/oauth-authorization-server')->assertOk()
            ->assertJsonPath('code_challenge_methods_supported.0', 'S256')
            ->assertJsonMissingPath('registration_endpoint');

        $user = McpOAuthUser::query()->create(['name' => 'Editor']);
        $unscoped = $this->accessToken($user, '');
        $this->tools($unscoped)->assertForbidden();

        $token = $this->accessToken($user, 'mcp:use');
        $this->tools($token)->assertOk()
            ->assertJsonPath('result.tools.0._meta.securitySchemes.0.scopes.0', 'mcp:use');
    }

    private function accessToken(McpOAuthUser $user, string $scope): string
    {
        $redirect = 'https://client.example/callback';
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('MCP client', [$redirect], confidential: false);
        $verifier = Str::random(64);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, binary: true)), '+/', '-_'), '=');
        $this->actingAs($user, 'web');

        Passport::authorizationView(fn (array $parameters) => response($parameters['authToken']));

        $consent = $this->get('/oauth/authorize?'.http_build_query([
            'client_id' => $client->getKey(),
            'redirect_uri' => $redirect,
            'response_type' => 'code',
            'scope' => $scope,
            'state' => 'test-state',
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ]))->assertOk();

        $approval = $this->post('/oauth/authorize', ['auth_token' => $consent->getContent()])->assertRedirect();
        parse_str(parse_url($approval->headers->get('Location'), PHP_URL_QUERY), $parameters);
        $this->assertSame('test-state', $parameters['state']);

        return $this->postJson('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $client->getKey(),
            'redirect_uri' => $redirect,
            'code_verifier' => $verifier,
            'code' => $parameters['code'],
        ])->assertOk()->json('access_token');
    }

    private function tools(?string $token = null): TestResponse
    {
        Auth::forgetGuards();
        $headers = ['Accept' => 'application/json, text/event-stream'];

        if ($token !== null) {
            $headers['Authorization'] = 'Bearer '.$token;
        }

        return $this->postJson('/mcp/content', [
            'jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list',
        ], $headers);
    }
}
