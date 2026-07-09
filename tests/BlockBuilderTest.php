<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\Blocks\HeadingBlock;
use Xentixar\FilamentContent\Blocks\ParagraphBlock;
use Xentixar\FilamentContent\Blocks\QuoteBlock;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;

class BlockBuilderTest extends TestCase
{
    public function test_default_blocks_are_registered(): void
    {
        $registry = app(BlockRegistry::class);

        $this->assertTrue($registry->all()->has(HeadingBlock::name()));
        $this->assertTrue($registry->all()->has(ParagraphBlock::name()));
        $this->assertTrue($registry->all()->has(QuoteBlock::name()));
    }

    public function test_block_registry_renders_blocks_to_html(): void
    {
        $html = app(BlockRegistry::class)->render([
            [
                'type' => 'heading',
                'data' => ['content' => 'Hello Blocks', 'level' => 'h2'],
            ],
            [
                'type' => 'paragraph',
                'data' => ['content' => "First paragraph.\n\nSecond paragraph."],
            ],
            [
                'type' => 'quote',
                'data' => ['content' => 'Build modular content.', 'citation' => 'Filament Content'],
            ],
        ]);

        $this->assertStringContainsString('<h2>Hello Blocks</h2>', $html);
        $this->assertStringContainsString('<p>First paragraph.</p>', $html);
        $this->assertStringContainsString('<p>Second paragraph.</p>', $html);
        $this->assertStringContainsString('<blockquote><p>Build modular content.</p><cite>Filament Content</cite></blockquote>', $html);
    }

    public function test_content_entry_body_renders_blocks_when_present(): void
    {
        $entry = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'block-post',
            'title' => 'Block Post',
            'status' => 'published',
            'data' => [
                'blocks' => [
                    [
                        'type' => 'heading',
                        'data' => ['content' => 'Rendered Title', 'level' => 'h2'],
                    ],
                    [
                        'type' => 'paragraph',
                        'data' => ['content' => 'Rendered paragraph.'],
                    ],
                ],
            ],
        ]);

        $this->assertStringContainsString('<h2>Rendered Title</h2>', $entry->body());
        $this->assertStringContainsString('<p>Rendered paragraph.</p>', $entry->body());
    }

    public function test_content_entry_body_falls_back_to_rich_text_field(): void
    {
        $entry = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'rich-text-post',
            'title' => 'Rich Text Post',
            'status' => 'published',
            'data' => ['body' => '<p>Classic body.</p>'],
        ]);

        $this->assertSame('<p>Classic body.</p>', $entry->body());
    }

    public function test_frontend_show_renders_block_content(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'block-post',
            'title' => 'Block Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => [
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'data' => ['content' => 'Visible block content.'],
                    ],
                ],
            ],
        ]);

        $this->get(route('filament-content.blog.show', 'block-post'))
            ->assertOk()
            ->assertSee('Visible block content.', false);
    }
}
