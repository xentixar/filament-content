<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Support\TableOfContents;

class TableOfContentsTest extends TestCase
{
    public function test_process_injects_ids_and_builds_items(): void
    {
        $result = app(TableOfContents::class)->process(
            '<h2>Getting started</h2><p>Intro</p><h3>Install</h3><h2>Next steps</h2>',
        );

        $this->assertCount(3, $result['items']);
        $this->assertSame('getting-started', $result['items'][0]['id']);
        $this->assertSame('Getting started', $result['items'][0]['text']);
        $this->assertSame(2, $result['items'][0]['level']);
        $this->assertStringContainsString('id="getting-started"', $result['body']);
        $this->assertStringContainsString('id="install"', $result['body']);
    }

    public function test_process_returns_original_body_when_below_min_headings(): void
    {
        $html = '<h2>Only one</h2><p>Body</p>';

        $result = app(TableOfContents::class)->process($html, ['h2'], 2);

        $this->assertSame([], $result['items']);
        $this->assertSame($html, $result['body']);
    }

    public function test_blog_show_renders_table_of_contents(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'toc-post',
            'title' => 'TOC Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => [
                'body' => '<h2>First section</h2><p>One</p><h2>Second section</h2><p>Two</p>',
            ],
        ]);

        $this->get(route('filament-content.blog.show', 'toc-post'))
            ->assertOk()
            ->assertSee('Contents')
            ->assertSee('First section')
            ->assertSee('Second section')
            ->assertSee('id="first-section"', false);
    }

    public function test_blog_show_hides_table_of_contents_when_disabled(): void
    {
        config(['filament-content.frontend.toc.enabled' => false]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'no-toc-post',
            'title' => 'No TOC Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => [
                'body' => '<h2>First section</h2><p>One</p><h2>Second section</h2><p>Two</p>',
            ],
        ]);

        $this->get(route('filament-content.blog.show', 'no-toc-post'))
            ->assertOk()
            ->assertDontSee('Contents');
    }
}
