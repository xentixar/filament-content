<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;

class SeoTest extends TestCase
{
    public function test_sitemap_lists_published_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'draft-post',
            'title' => 'Draft Post',
            'status' => 'draft',
        ]);

        $this->get(route('filament-content.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('filament-content.blog.index'), false)
            ->assertSee(route('filament-content.blog.show', 'hello-world'), false)
            ->assertDontSee('draft-post');
    }

    public function test_content_entry_exposes_structured_data(): void
    {
        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'seo' => [
                'meta_title' => 'Custom SEO Title',
                'meta_description' => 'Custom description.',
            ],
            'data' => ['excerpt' => 'Fallback excerpt.'],
        ]);

        $data = $post->structuredData();

        $this->assertSame('BlogPosting', $data['@type']);
        $this->assertSame('Custom SEO Title', $data['headline']);
        $this->assertSame('Custom description.', $data['description']);
        $this->assertSame($post->url(), $data['url']);
    }

    public function test_blog_show_includes_structured_data(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'A short summary.'],
        ]);

        $this->get(route('filament-content.blog.show', 'hello-world'))
            ->assertOk()
            ->assertSee('application/ld+json', false)
            ->assertSee('BlogPosting', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('og:title', false);
    }
}
