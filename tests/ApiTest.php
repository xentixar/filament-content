<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;

class ApiTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.api', true);
        $app['config']->set('filament-content.modules.password_protection', true);
    }

    public function test_posts_index_returns_published_posts_only(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'Published excerpt.'],
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'draft-post',
            'title' => 'Draft Post',
            'status' => 'draft',
            'data' => ['excerpt' => 'Draft excerpt.'],
        ]);

        $this->getJson(route('filament-content.api.posts.index'))
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'hello-world')
            ->assertJsonPath('data.0.title', 'Hello World')
            ->assertJsonMissing(['slug' => 'draft-post']);
    }

    public function test_posts_index_omits_body(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['body' => '<p>Secret body</p>'],
        ]);

        $response = $this->getJson(route('filament-content.api.posts.index'));

        $response->assertOk();
        $this->assertArrayNotHasKey('body', $response->json('data.0'));
    }

    public function test_posts_show_returns_full_post(): void
    {
        $category = Term::query()->create([
            'taxonomy' => Category::slug(),
            'slug' => 'news',
            'name' => 'News',
        ]);

        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'seo' => ['meta_title' => 'SEO Title'],
            'data' => [
                'excerpt' => 'Short summary.',
                'body' => '<p>Full body.</p>',
            ],
        ]);

        $post->syncTaxonomyTerms(Category::slug(), [$category->id]);
        $post->syncTaxonomyTerms(Tag::slug(), []);

        $this->getJson(route('filament-content.api.posts.show', 'hello-world'))
            ->assertOk()
            ->assertJsonPath('data.slug', 'hello-world')
            ->assertJsonPath('data.body', '<p>Full body.</p>')
            ->assertJsonPath('data.seo.meta_title', 'SEO Title')
            ->assertJsonPath('data.terms.0.slug', 'news');
    }

    public function test_draft_post_is_not_available_via_api(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'draft-post',
            'title' => 'Draft Post',
            'status' => 'draft',
        ]);

        $this->getJson(route('filament-content.api.posts.show', 'draft-post'))
            ->assertNotFound();
    }

    public function test_password_protected_post_is_not_available_via_api(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
            'data' => ['body' => '<p>Hidden body.</p>'],
        ]);

        $this->getJson(route('filament-content.api.posts.show', 'secret-post'))
            ->assertForbidden();
    }

    public function test_password_protected_post_omits_excerpt_from_index(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
            'data' => ['excerpt' => 'Hidden excerpt.'],
        ]);

        $this->getJson(route('filament-content.api.posts.index'))
            ->assertOk()
            ->assertJsonPath('data.0.password_protected', true)
            ->assertJsonMissing(['excerpt' => 'Hidden excerpt.']);
    }
}
