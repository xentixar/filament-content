<?php

namespace Xentixar\FilamentContent\Tests;

use Tiptap\Editor;
use Tiptap\Nodes\Document;
use Xentixar\FilamentContent\Editor\ImageCaption;
use Xentixar\FilamentContent\Editor\ImageCaptionExtension;

class ImageCaptionTest extends TestCase
{
    public function test_image_caption_is_stored_as_data_attribute_in_html(): void
    {
        $html = (new Editor([
            'extensions' => [
                new Document,
                app(ImageCaptionExtension::class),
            ],
        ]))
            ->setContent([
                'type' => 'doc',
                'content' => [[
                    'type' => 'image',
                    'attrs' => [
                        'src' => 'https://example.com/photo.jpg',
                        'alt' => 'A photo',
                        'caption' => 'Photo caption',
                    ],
                ]],
            ])
            ->getHTML();

        $this->assertStringContainsString('data-caption="Photo caption"', $html);
        $this->assertStringContainsString('alt="A photo"', $html);
    }

    public function test_image_caption_enrichment_renders_figure_with_figcaption(): void
    {
        $html = ImageCaption::enrichHtml('<img src="https://example.com/photo.jpg" alt="A photo" data-caption="Photo caption">');

        $this->assertStringContainsString('<figure>', $html);
        $this->assertStringContainsString('<figcaption>Photo caption</figcaption>', $html);
        $this->assertStringNotContainsString('data-caption=', $html);
    }

    public function test_image_without_caption_is_unchanged(): void
    {
        $html = (new Editor([
            'extensions' => [
                new Document,
                app(ImageCaptionExtension::class),
            ],
        ]))
            ->setContent([
                'type' => 'doc',
                'content' => [[
                    'type' => 'image',
                    'attrs' => [
                        'src' => 'https://example.com/photo.jpg',
                        'alt' => 'A photo',
                    ],
                ]],
            ])
            ->getHTML();

        $this->assertStringContainsString('<img', $html);
        $this->assertStringNotContainsString('data-caption=', $html);
        $this->assertSame($html, ImageCaption::enrichHtml($html));
    }
}
