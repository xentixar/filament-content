<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\Filament\AdminPanel;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Filament\Resources\Categories\CategoryResource;
use Xentixar\FilamentContent\Filament\Resources\Comments\CommentResource;
use Xentixar\FilamentContent\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;

class AdminNavigationTest extends TestCase
{
    public function test_admin_resources_use_prefixed_route_slugs(): void
    {
        config([
            'filament-content.admin.route_prefix' => 'content',
            'filament-content.admin.navigation_group' => 'Filament Content',
        ]);

        $this->assertSame('content/blog-posts', BlogPostResource::getSlug());
        $this->assertSame('content/categories', CategoryResource::getSlug());
        $this->assertSame('content/tags', TagResource::getSlug());
        $this->assertSame('content/comments', CommentResource::getSlug());
        $this->assertSame('content/newsletter-subscribers', NewsletterSubscriberResource::getSlug());
    }

    public function test_admin_resources_share_configured_navigation_group(): void
    {
        config(['filament-content.admin.navigation_group' => 'Filament Content']);

        $this->assertSame('Filament Content', BlogPostResource::getNavigationGroup());
        $this->assertSame('Filament Content', CategoryResource::getNavigationGroup());
        $this->assertSame('Filament Content', CommentResource::getNavigationGroup());
        $this->assertSame('Filament Content', AdminPanel::navigationGroup());
    }

    public function test_route_prefix_can_be_disabled(): void
    {
        config(['filament-content.admin.route_prefix' => '']);

        $this->assertSame('blog-posts', BlogPostResource::getSlug());
    }
}
