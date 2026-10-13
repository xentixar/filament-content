<?php

namespace Xentixar\FilamentContent\Tests;

use Illuminate\Support\Facades\Storage;
use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\Blocks\ImageBlock;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Media\MediaPath;
use Xentixar\FilamentContent\Models\ContentEntry;

class MediaTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.media', true);
        $app['config']->set('filament-content.modules.block_builder', true);
        $app['config']->set('filament-content.modules.frontend', true);
        $app['config']->set('filament-content.modules.seo', true);
        $app['config']->set('filesystems.disks.public', [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => 'http://localhost/storage',
            'visibility' => 'public',
        ]);
    }

    public function test_image_block_is_registered_when_media_module_is_enabled(): void
    {
        $this->assertTrue(app(BlockRegistry::class)->all()->has(ImageBlock::name()));
    }

    public function test_image_block_renders_figure_with_alt_and_caption(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('content/photo.jpg', 'fake-image');

        $html = app(BlockRegistry::class)->render([
            [
                'type' => 'image',
                'data' => [
                    'image' => 'content/photo.jpg',
                    'alt' => 'A photo',
                    'caption' => 'Photo caption',
                ],
            ],
        ]);

        $this->assertStringContainsString('<figure>', $html);
        $this->assertStringContainsString('alt="A photo"', $html);
        $this->assertStringContainsString('<figcaption>Photo caption</figcaption>', $html);
        $this->assertStringContainsString(MediaPath::url('content/photo.jpg'), $html);
    }

    public function test_slug_filename_is_url_safe_and_unique(): void
    {
        $disk = Storage::fake('public');
        $disk->put('content/my-sample-feature-image.png', 'taken');

        $this->assertSame('photo-final-v12.jpg', MediaPath::slugFilename('Photo (Final) v1.2.JPG', 'jpg', $disk, 'content'));
        $this->assertSame('my-sample-feature-image-2.png', MediaPath::slugFilename('My Sample Feature Image.PNG', 'png', $disk, 'content/'));
        $this->assertSame('no-extension', MediaPath::slugFilename('No Extension', null, $disk, 'content'));
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{40}\.png$/', MediaPath::slugFilename('日本 画像.png', 'png', $disk));
    }

    public function test_featured_image_url_and_frontend_rendering(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('content/hero.jpg', 'fake-image');

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'featured-post',
            'title' => 'Featured Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => [
                'featured_image' => 'content/hero.jpg',
                'body' => '<p>Post body.</p>',
            ],
        ]);

        $post = ContentEntry::query()->where('slug', 'featured-post')->first();

        $this->assertSame(MediaPath::url('content/hero.jpg'), $post->featuredImageUrl());

        $this->get(route('filament-content.blog.show', 'featured-post'))
            ->assertOk()
            ->assertSee('class="featured-image"', false)
            ->assertSee(MediaPath::url('content/hero.jpg'), false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('summary_large_image', false)
            ->assertSee('Post body.', false);

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('class="post-featured__image"', false)
            ->assertSee(MediaPath::url('content/hero.jpg'), false);
    }
}
