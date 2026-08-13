<?php

namespace Xentixar\FilamentContent\Tests;

use Laravel\Scout\ScoutServiceProvider;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\ScoutContentEntry;
use Xentixar\FilamentContent\Search\SearchManager;

class ScoutSearchTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ...parent::getPackageProviders($app),
            ScoutServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.search', true);
        $app['config']->set('filament-content.modules.password_protection', true);
        $app['config']->set('filament-content.search.driver', 'scout');
        $app['config']->set('scout.driver', 'collection');
    }

    public function test_scout_content_entry_builds_searchable_payload(): void
    {
        $entry = ScoutContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'Laravel tips and tricks.'],
        ]);

        $this->assertSame('Hello World', $entry->toSearchableArray()['title']);
        $this->assertTrue($entry->shouldBeSearchable());
    }

    public function test_scout_search_driver_finds_published_posts(): void
    {
        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'Laravel tips and tricks.'],
        ]);

        ScoutContentEntry::query()->find($post->id)?->searchable();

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

    public function test_scout_search_excludes_password_protected_posts(): void
    {
        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Laravel Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
            'data' => ['body' => '<p>Laravel secrets inside.</p>'],
        ]);

        ScoutContentEntry::query()->find($post->id)?->searchable();

        $results = app(SearchManager::class)
            ->search('Laravel', BlogPost::slug())
            ->pluck('slug')
            ->all();

        $this->assertSame([], $results);
    }
}
