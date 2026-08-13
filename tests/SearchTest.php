<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Search\SearchManager;

class SearchTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.search', true);
        $app['config']->set('filament-content.modules.api', true);
        $app['config']->set('filament-content.modules.password_protection', true);
    }

    public function test_database_search_driver_finds_published_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'Laravel tips and tricks.'],
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'draft-post',
            'title' => 'Draft Laravel Post',
            'status' => 'draft',
            'data' => ['excerpt' => 'Laravel draft.'],
        ]);

        $results = app(SearchManager::class)
            ->search('Laravel', BlogPost::slug())
            ->pluck('slug')
            ->all();

        $this->assertSame(['hello-world'], $results);
    }

    public function test_frontend_search_page_returns_matching_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['body' => '<p>Filament content management.</p>'],
        ]);

        $this->get(route('filament-content.blog.search', ['q' => 'Filament']))
            ->assertOk()
            ->assertSee('Results for')
            ->assertSee('Hello World');
    }

    public function test_api_search_returns_matching_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'Searchable excerpt.'],
        ]);

        $this->getJson(route('filament-content.api.search', ['q' => 'Searchable']))
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'hello-world');
    }

    public function test_search_excludes_password_protected_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Laravel Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
            'data' => ['body' => '<p>Laravel secrets inside.</p>'],
        ]);

        $results = app(SearchManager::class)
            ->search('Laravel', BlogPost::slug())
            ->pluck('slug')
            ->all();

        $this->assertSame([], $results);
    }
}
