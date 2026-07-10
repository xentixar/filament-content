<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Themes\DefaultTheme;
use Xentixar\FilamentContent\Themes\ThemeRegistry;

class FrontendBlogTest extends TestCase
{
    public function test_default_theme_is_registered(): void
    {
        $registry = app(ThemeRegistry::class);

        $this->assertInstanceOf(DefaultTheme::class, $registry->active());
    }

    public function test_blog_index_lists_published_posts_only(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'A published post.'],
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'draft-post',
            'title' => 'Draft Post',
            'status' => 'draft',
            'data' => ['excerpt' => 'Still a draft.'],
        ]);

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('Hello World')
            ->assertSee('A published post.')
            ->assertDontSee('Draft Post');
    }

    public function test_blog_show_displays_published_post(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => [
                'excerpt' => 'Short summary.',
                'body' => '<p>Full post body.</p>',
            ],
        ]);

        $this->get(route('filament-content.blog.show', 'hello-world'))
            ->assertOk()
            ->assertSee('Hello World')
            ->assertSee('Short summary.')
            ->assertSee('Full post body.');
    }

    public function test_draft_post_is_not_publicly_visible(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'draft-post',
            'title' => 'Draft Post',
            'status' => 'draft',
        ]);

        $this->get(route('filament-content.blog.show', 'draft-post'))
            ->assertNotFound();
    }

    public function test_blog_show_renders_colored_text(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'colored-post',
            'title' => 'Colored Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => [
                'body' => '<p><span class="color" data-color="red" style="--color: #dc2626; --dark-color: #f87171">Colored text</span></p>',
            ],
        ]);

        $this->get(route('filament-content.blog.show', 'colored-post'))
            ->assertOk()
            ->assertSee('Colored text', false)
            ->assertSee('class="color"', false)
            ->assertSee('--color: #dc2626', false);
    }
}
