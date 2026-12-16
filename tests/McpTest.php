<?php

namespace Xentixar\FilamentContent\Tests;

use Filament\Support\SupportServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Laravel\Mcp\Facades\Mcp;
use Laravel\Mcp\Server\McpServiceProvider;
use Livewire\LivewireServiceProvider;
use LogicException;
use Xentixar\FilamentContent\Enums\NewsletterStatus;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\NewsletterSubscriber;
use Xentixar\FilamentContent\Modules\Modules\McpModule;

class McpTest extends TestCase
{
    protected function setUp(): void
    {
        if (! class_exists(Mcp::class)) {
            $this->markTestSkipped('Install laravel/mcp ^1.4 to run the MCP integration tests.');
        }

        parent::setUp();

        User::query()->create(['name' => 'Editor']);
        User::query()->create(['name' => 'Reader']);

        Auth::viaRequest('mcp-test-token', function (Request $request): ?User {
            return match ($request->bearerToken()) {
                'editor' => User::query()->where('name', 'Editor')->first(),
                'reader' => User::query()->where('name', 'Reader')->first(),
                default => null,
            };
        });

        Gate::define('filament-content.mcp.read', fn (User $user, string $collection): bool => $user->name === 'Editor' || $collection === 'entries:blog_post');
        Gate::define('filament-content.mcp.write', fn (User $user): bool => $user->name === 'Editor');
    }

    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), McpServiceProvider::class, LivewireServiceProvider::class, SupportServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set([
            'filament-content.modules.mcp' => true,
            'app.debug' => true,
            'filament-content.modules.localization' => true,
            'filament-content.modules.newsletter' => true,
            'filament-content.modules.password_protection' => true,
            'filament-content.mcp.guard' => 'mcp-test',
            'filament-content.mcp.write' => true,
            'auth.guards.mcp-test' => ['driver' => 'mcp-test-token', 'provider' => 'users'],
        ]);
    }

    public function test_http_handshake_requires_a_valid_bearer_token_and_discovers_tools(): void
    {
        $params = [
            'protocolVersion' => '2025-11-25',
            'capabilities' => (object) [],
            'clientInfo' => ['name' => 'Integration test', 'version' => '1.0'],
        ];

        $this->rpc('initialize', $params, null)->assertUnauthorized()->assertHeader('WWW-Authenticate');
        $this->rpc('initialize', $params, 'invalid')->assertUnauthorized();
        $this->rpc('initialize', $params)->assertOk()->assertJsonPath('result.serverInfo.name', 'Filament Content');

        $this->rpc('tools/list')->assertOk()
            ->assertJsonPath('result.tools.0.name', 'describe_content')
            ->assertJsonPath('result.tools.0.annotations.readOnlyHint', true)
            ->assertJsonFragment(['name' => 'save_entry']);

        config(['filament-content.mcp.write' => false]);
        $this->rpc('tools/list')->assertOk()->assertJsonCount(3, 'result.tools');
        $this->tool('save_author', ['name' => 'A'])->assertJsonPath('error.code', -32602);
    }

    public function test_collection_grants_separate_read_and_write_access(): void
    {
        $this->tool('describe_content', [], 'reader')->assertOk()
            ->assertJsonCount(1, 'result.structuredContent.collections')
            ->assertJsonPath('result.structuredContent.collections.0.writable', false);

        $this->tool('list_content', ['collection' => 'authors'], 'reader')
            ->assertJsonPath('result.isError', true);

        $this->tool('save_entry', ['content_type' => 'blog_post', 'title' => 'Denied'], 'reader')
            ->assertJsonPath('result.isError', true);

        $this->assertDatabaseCount('content_entries', 0);
    }

    public function test_external_oauth_advertises_the_configured_issuer_and_uses_the_guard(): void
    {
        config([
            'filament-content.mcp.oauth' => true,
            'filament-content.mcp.authorization_server' => 'https://identity.example',
            'filament-content.mcp.path' => 'mcp/external',
        ]);
        app(McpModule::class)->boot();

        $challenge = 'Bearer resource_metadata="http://localhost/.well-known/oauth-protected-resource/mcp/external"';
        $this->rpc('tools/list', token: null, path: '/mcp/external')
            ->assertUnauthorized()->assertHeader('WWW-Authenticate', $challenge);
        $this->rpc('tools/list', token: 'invalid', path: '/mcp/external')
            ->assertUnauthorized()->assertHeader('WWW-Authenticate', $challenge);

        $this->getJson('/.well-known/oauth-protected-resource/mcp/external')->assertOk()
            ->assertJsonPath('resource', 'http://localhost/mcp/external')
            ->assertJsonPath('authorization_servers.0', 'https://identity.example')
            ->assertJsonPath('scopes_supported.0', 'mcp:use');

        $this->rpc('tools/list', path: '/mcp/external')->assertOk()
            ->assertJsonPath('result.tools.0._meta.securitySchemes.0.scopes.0', 'mcp:use');
        $this->rpc('tools/call', ['name' => 'describe_content'], path: '/mcp/external')->assertOk()
            ->assertJsonPath('result.structuredContent.collections.0.collection', 'authors');
    }

    public function test_oauth_requires_an_external_issuer(): void
    {
        config(['filament-content.mcp.oauth' => true]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('MCP OAuth requires an external authorization server URL.');

        app(McpModule::class)->boot();
    }

    public function test_oauth_requires_a_validating_guard(): void
    {
        config([
            'filament-content.mcp.oauth' => true,
            'filament-content.mcp.authorization_server' => 'https://identity.example',
            'filament-content.mcp.guard' => null,
        ]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('External MCP OAuth requires a guard that validates resource-bound access tokens.');

        app(McpModule::class)->boot();
    }

    public function test_editor_can_create_and_patch_linked_content_with_a_revision(): void
    {
        $author = $this->save('save_author', ['name' => 'Alice']);
        $category = $this->save('save_term', ['taxonomy' => 'category', 'name' => 'Laravel']);
        $tag = $this->save('save_term', ['taxonomy' => 'tag', 'name' => 'PHP']);
        $entry = $this->save('save_entry', [
            'content_type' => 'blog_post',
            'title' => 'First post',
            'author_id' => $author,
            'body_html' => '<p onclick="example">Hello</p><script>example</script>',
            'term_ids' => ['category' => [$category], 'tag' => [$tag]],
            'seo' => ['meta_title' => 'Original meta title'],
        ]);

        $post = ContentEntry::query()->findOrFail($entry);
        $this->assertSame('<p>Hello</p>', $post->body());
        $this->assertSame('draft', $post->status->value);
        $this->assertSame('en', $post->locale);

        $this->tool('save_entry', [
            'content_type' => 'blog_post', 'id' => $entry, 'title' => 'Changed',
            'term_ids' => ['category' => [$tag]],
        ])->assertJsonPath('result.isError', true);
        $this->assertSame('First post', $post->fresh()->title);
        $this->assertDatabaseCount('content_revisions', 0);

        $this->save('save_entry', [
            'content_type' => 'blog_post', 'id' => $entry, 'title' => 'Second title',
            'term_ids' => ['category' => []], 'seo' => ['meta_description' => 'Description'],
        ]);
        $this->assertDatabaseHas('content_revisions', ['content_entry_id' => $entry, 'title' => 'First post', 'user_id' => 1]);
        $this->assertDatabaseCount('content_entry_term', 1);

        $post->update(['password' => 'private value']);
        $this->tool('read_content', ['collection' => 'entries:blog_post', 'id' => $entry])
            ->assertJsonPath('result.structuredContent.record.title', 'Second title')
            ->assertJsonPath('result.structuredContent.record.slug', 'first-post')
            ->assertJsonPath('result.structuredContent.record.body_html', '<p>Hello</p>')
            ->assertJsonPath('result.structuredContent.record.seo.meta_title', 'Original meta title')
            ->assertJsonPath('result.structuredContent.record.term_ids.tag.0', $tag)
            ->assertJsonPath('result.structuredContent.record.password_protected', true)
            ->assertJsonMissingPath('result.structuredContent.record.password');

        $this->tool('list_content', ['collection' => 'entries:blog_post', 'search' => 'Second', 'per_page' => 1], 'reader')
            ->assertJsonPath('result.structuredContent.items.0.id', $entry)
            ->assertJsonMissingPath('result.structuredContent.items.0.body_html');
    }

    public function test_taxonomy_parents_cannot_create_a_cycle(): void
    {
        $parent = $this->save('save_term', ['taxonomy' => 'category', 'name' => 'Parent']);
        $child = $this->save('save_term', ['taxonomy' => 'category', 'name' => 'Child', 'parent_id' => $parent]);

        $this->tool('save_term', ['taxonomy' => 'category', 'id' => $parent, 'parent_id' => $child])
            ->assertJsonPath('result.isError', true);
        $this->assertDatabaseHas('content_terms', ['id' => $parent, 'parent_id' => null]);

        $this->tool('read_content', ['collection' => 'terms:tag', 'id' => $child])
            ->assertJsonPath('result.isError', true);
    }

    public function test_rich_text_can_replace_blocks_only_when_the_agent_explicitly_clears_them(): void
    {
        $id = $this->save('save_entry', [
            'content_type' => 'blog_post',
            'title' => 'Block post',
            'blocks' => [['type' => 'paragraph', 'data' => ['content' => 'A paragraph.']]],
        ]);
        $update = ['content_type' => 'blog_post', 'id' => $id, 'body_html' => '<p>Rich text</p>'];

        $this->tool('save_entry', $update)->assertJsonPath('result.isError', true);
        $this->tool('read_content', ['collection' => 'entries:blog_post', 'id' => $id])
            ->assertJsonPath('result.structuredContent.record.body_html', '<p>A paragraph.</p>');

        $this->tool('save_entry', [...$update, 'blocks' => []])
            ->assertJsonPath('result.structuredContent.record.body_html', '<p>Rich text</p>')
            ->assertJsonPath('result.structuredContent.record.blocks', []);
    }

    public function test_featured_image_upload_is_gated_and_updates_the_post_with_a_revision(): void
    {
        $this->rpc('tools/list')->assertOk()->assertJsonMissing(['name' => 'upload_featured_image']);
        config(['filament-content.modules.media' => true]);
        $this->rpc('tools/list')->assertOk()->assertJsonFragment(['name' => 'upload_featured_image']);

        $disk = Storage::fake('public');
        $disk->put('content/previous.jpg', 'Previous image');
        $post = ContentEntry::query()->create([
            'content_type' => 'blog_post',
            'slug' => 'upload-test',
            'title' => 'Upload test',
            'status' => 'draft',
            'data' => ['featured_image' => 'content/previous.jpg', 'excerpt' => 'Keep the excerpt.'],
        ]);
        $png = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lXcAAAAASUVORK5CYII=';
        $arguments = ['post_id' => $post->id, 'filename' => 'Cover.jpeg', 'image_base64' => $png];

        $this->tool('upload_featured_image', $arguments, 'reader')->assertJsonPath('result.isError', true);
        $this->tool('upload_featured_image', [...$arguments, 'image_base64' => base64_encode('not an image')])
            ->assertJsonPath('result.isError', true);
        $this->assertSame(['content/previous.jpg'], $disk->allFiles('content'));
        $this->assertDatabaseCount('content_revisions', 0);

        $response = $this->tool('upload_featured_image', $arguments)->assertOk()
            ->assertJsonPath('result.isError', false)
            ->assertJsonPath('result.structuredContent.id', $post->id);

        $post->refresh();
        $path = $post->data['featured_image'];
        $this->assertStringEndsWith('/cover.png', $path);
        $this->assertSame(base64_decode($png), $disk->get($path));
        $this->assertSame('Keep the excerpt.', $post->excerpt());
        $this->assertSame('draft', $post->status->value);
        $this->assertSame('content/previous.jpg', $post->revisions()->firstOrFail()->data['featured_image']);
        $disk->assertExists('content/previous.jpg');
        $response->assertJsonPath('result.structuredContent.featured_image_url', $post->featuredImageUrl());

        $this->tool('read_content', ['collection' => 'entries:blog_post', 'id' => $post->id])
            ->assertJsonPath('result.structuredContent.record.featured_image_url', $post->featuredImageUrl());

        ContentEntry::updating(fn (): bool => false);
        $this->tool('upload_featured_image', $arguments)->assertJsonPath('result.isError', true);
        $this->assertCount(2, $disk->allFiles('content'));
        $this->assertSame($path, $post->fresh()->data['featured_image']);
        $this->assertDatabaseCount('content_revisions', 1);

        config(['filament-content.mcp.write' => false]);
        $this->rpc('tools/list')->assertOk()->assertJsonMissing(['name' => 'upload_featured_image']);
    }

    public function test_featured_image_removal_is_gated_and_preserves_the_image_in_a_revision(): void
    {
        $this->rpc('tools/list')->assertOk()->assertJsonMissing(['name' => 'remove_featured_image']);
        config(['filament-content.modules.media' => true]);
        $this->rpc('tools/list')->assertOk()->assertJsonFragment(['name' => 'remove_featured_image']);

        $path = 'content/cover.jpg';
        $disk = Storage::fake('public');
        $disk->put($path, 'Featured image');
        $post = ContentEntry::query()->create([
            'content_type' => 'blog_post',
            'slug' => 'removal-test',
            'title' => 'Removal test',
            'status' => 'published',
            'data' => ['featured_image' => $path, 'excerpt' => 'Keep the excerpt.'],
        ]);
        $arguments = ['post_id' => $post->id];

        $this->tool('remove_featured_image', $arguments, 'reader')->assertJsonPath('result.isError', true);
        $this->tool('remove_featured_image', ['post_id' => $post->id + 1])->assertJsonPath('result.isError', true);
        $this->assertSame($path, $post->fresh()->data['featured_image']);
        $this->assertDatabaseCount('content_revisions', 0);

        $this->tool('remove_featured_image', $arguments)->assertOk()
            ->assertJsonPath('result.isError', false)
            ->assertJsonPath('result.structuredContent.id', $post->id)
            ->assertJsonPath('result.structuredContent.featured_image_url', null);

        $post->refresh();
        $this->assertSame(['excerpt' => 'Keep the excerpt.'], $post->data);
        $this->assertSame('published', $post->status->value);
        $this->assertSame($path, $post->revisions()->firstOrFail()->data['featured_image']);
        $disk->assertExists($path);

        $this->tool('read_content', ['collection' => 'entries:blog_post', 'id' => $post->id])
            ->assertJsonPath('result.structuredContent.record.featured_image_url', null);

        $this->tool('remove_featured_image', $arguments)->assertJsonPath('result.isError', false);
        $this->assertDatabaseCount('content_revisions', 1);

        config(['filament-content.mcp.write' => false]);
        $this->rpc('tools/list')->assertOk()->assertJsonMissing(['name' => 'remove_featured_image']);
    }

    public function test_subscriber_moderation_omits_the_unsubscribe_token(): void
    {
        $subscriber = NewsletterSubscriber::query()->create([
            'email' => 'subscriber@example.com',
            'status' => NewsletterStatus::Subscribed,
            'subscribed_at' => now(),
        ]);

        $params = ['collection' => 'newsletter', 'id' => $subscriber->id, 'status' => 'unsubscribed'];
        $this->tool('moderate_content', $params)
            ->assertJsonPath('result.structuredContent.record.status', 'unsubscribed')
            ->assertJsonMissingPath('result.structuredContent.record.unsubscribe_token');
        $unsubscribedAt = $subscriber->fresh()->unsubscribed_at;

        $this->travel(5)->minutes();
        $this->tool('moderate_content', $params)->assertJsonPath('result.isError', false);
        $this->assertEquals($unsubscribedAt, $subscriber->fresh()->unsubscribed_at);
    }

    private function save(string $tool, array $arguments): int
    {
        $response = $this->tool($tool, $arguments);
        $response->assertOk();
        $this->assertFalse($response->json('result.isError'), $response->getContent());

        return $response->json('result.structuredContent.record.id');
    }

    private function tool(string $tool, array $arguments, string $token = 'editor'): TestResponse
    {
        return $this->rpc('tools/call', ['name' => $tool, 'arguments' => (object) $arguments], $token);
    }

    private function rpc(string $method, array $params = [], ?string $token = 'editor', string $path = '/mcp/content'): TestResponse
    {
        Auth::forgetGuards();

        $headers = ['Accept' => 'application/json, text/event-stream'];

        if ($token !== null) {
            $headers['Authorization'] = 'Bearer '.$token;
        }

        return $this->postJson($path, [
            'jsonrpc' => '2.0', 'id' => 1, 'method' => $method, 'params' => (object) $params,
        ], $headers);
    }
}
