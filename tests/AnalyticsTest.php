<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\ContentEntryView;

class AnalyticsTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.frontend', true);
        $app['config']->set('filament-content.modules.analytics', true);
        $app['config']->set('filament-content.analytics.track_views', true);
    }

    public function test_post_show_records_a_page_view(): void
    {
        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'tracked-post',
            'title' => 'Tracked Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['body' => '<p>Tracked body.</p>'],
        ]);

        $this->assertSame(0, $post->viewCount());

        $this->get(route('filament-content.blog.show', 'tracked-post'))->assertOk();

        $this->assertSame(1, $post->fresh()->viewCount());
        $this->assertDatabaseCount('content_entry_views', 1);
    }

    public function test_views_are_not_recorded_when_analytics_module_is_disabled(): void
    {
        config(['filament-content.modules.analytics' => false]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'untracked-post',
            'title' => 'Untracked Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('filament-content.blog.show', 'untracked-post'))->assertOk();

        $this->assertDatabaseCount('content_entry_views', 0);
    }

    public function test_google_analytics_script_is_rendered_when_configured(): void
    {
        config(['filament-content.analytics.google_analytics_id' => 'G-TEST123']);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'tracked-post',
            'title' => 'Tracked Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123', false)
            ->assertSee('gtag(\'config\'', false);
    }
}
