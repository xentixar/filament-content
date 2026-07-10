<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\Author;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;

class ApiWriteTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.api', true);
        $app['config']->set('filament-content.api.write', true);
    }

    public function test_write_routes_require_authentication(): void
    {
        $this->postJson(route('filament-content.api.posts.store'), [
            'title' => 'API Post',
            'status' => 'draft',
        ])->assertUnauthorized();
    }

    public function test_store_creates_blog_post(): void
    {
        $user = $this->makeUser();

        $category = Term::query()->create([
            'taxonomy' => Category::slug(),
            'slug' => 'news',
            'name' => 'News',
        ]);

        $author = Author::query()->create([
            'name' => 'API User',
        ]);

        $this->actingAs($user)
            ->postJson(route('filament-content.api.posts.store'), [
                'title' => 'API Post',
                'slug' => 'api-post',
                'status' => 'published',
                'published_at' => now()->toIso8601String(),
                'author_id' => $author->id,
                'data' => [
                    'excerpt' => 'Created via API.',
                    'body' => '<p>API body.</p>',
                ],
                'seo' => ['meta_title' => 'API SEO'],
                'category_ids' => [$category->id],
            ])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'api-post')
            ->assertJsonPath('data.body', '<p>API body.</p>')
            ->assertJsonPath('data.terms.0.slug', 'news');

        $this->assertDatabaseHas('content_entries', [
            'slug' => 'api-post',
            'content_type' => BlogPost::slug(),
            'author_id' => $author->id,
        ]);
    }

    public function test_store_generates_slug_from_title_when_missing(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->postJson(route('filament-content.api.posts.store'), [
                'title' => 'Generated Slug Post',
                'status' => 'draft',
            ])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'generated-slug-post');
    }

    public function test_update_modifies_existing_post(): void
    {
        $user = $this->makeUser();

        $author = Author::query()->create(['name' => 'API User']);

        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'draft',
            'author_id' => $author->id,
            'data' => ['body' => '<p>Old body.</p>'],
        ]);

        $tag = Term::query()->create([
            'taxonomy' => Tag::slug(),
            'slug' => 'laravel',
            'name' => 'Laravel',
        ]);

        $this->actingAs($user)
            ->putJson(route('filament-content.api.posts.update', 'hello-world'), [
                'title' => 'Updated Title',
                'status' => 'published',
                'published_at' => now()->toIso8601String(),
                'data' => ['body' => '<p>New body.</p>'],
                'tag_ids' => [$tag->id],
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated Title')
            ->assertJsonPath('data.body', '<p>New body.</p>')
            ->assertJsonPath('data.terms.0.slug', 'laravel');

        $post->refresh();

        $this->assertSame('Updated Title', $post->title);
        $this->assertSame([$tag->id], $post->termIdsForTaxonomy(Tag::slug()));
    }

    public function test_destroy_soft_deletes_post(): void
    {
        $user = $this->makeUser();

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'delete-me',
            'title' => 'Delete Me',
            'status' => 'draft',
        ]);

        $this->actingAs($user)
            ->deleteJson(route('filament-content.api.posts.destroy', 'delete-me'))
            ->assertNoContent();

        $this->assertSoftDeleted('content_entries', ['slug' => 'delete-me']);
    }

    protected function makeUser(): User
    {
        return User::query()->create([
            'name' => 'API User',
            'email' => 'api@example.com',
            'password' => 'password',
        ]);
    }
}
