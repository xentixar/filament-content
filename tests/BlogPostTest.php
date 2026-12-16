<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\ContentTypes\ContentTypeRegistry;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Models\ContentEntry;

class BlogPostTest extends TestCase
{
    protected $enablesPackageDiscoveries = true;

    public function test_blog_post_is_registered_by_default(): void
    {
        $registry = app(ContentTypeRegistry::class);

        $this->assertTrue($registry->has('blog_post'));
        $this->assertInstanceOf(BlogPost::class, $registry->get('blog_post'));
    }

    public function test_blog_post_registers_its_filament_resource(): void
    {
        $registry = app(ContentTypeRegistry::class);

        $this->assertSame([BlogPostResource::class], $registry->resources());
    }

    public function test_blog_post_resource_scopes_entries_by_content_type(): void
    {
        ContentEntry::query()->create([
            'content_type' => 'blog_post',
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'draft',
        ]);

        ContentEntry::query()->create([
            'content_type' => 'page',
            'slug' => 'about',
            'title' => 'About',
            'status' => 'draft',
        ]);

        $this->assertSame(1, BlogPostResource::getEloquentQuery()->count());
    }
}
