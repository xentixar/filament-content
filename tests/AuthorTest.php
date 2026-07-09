<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Tests\User;

class AuthorTest extends TestCase
{
    public function test_custom_author_name_overrides_linked_user_on_frontend(): void
    {
        $user = User::query()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'authored-post',
            'title' => 'Authored Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'author_id' => $user->id,
            'data' => [
                'author_name' => 'Guest Writer',
                'body' => '<p>Post body.</p>',
            ],
        ]);

        $post = ContentEntry::query()->where('slug', 'authored-post')->first();

        $this->assertSame('Guest Writer', $post->authorName());

        $this->get(route('filament-content.blog.show', 'authored-post'))
            ->assertOk()
            ->assertSee('Guest Writer')
            ->assertDontSee('Admin User');
    }

    public function test_linked_user_name_is_used_when_custom_author_name_is_empty(): void
    {
        $user = User::query()->create([
            'name' => 'Editorial Team',
            'email' => 'editor@example.com',
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'team-post',
            'title' => 'Team Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'author_id' => $user->id,
            'data' => ['body' => '<p>Post body.</p>'],
        ]);

        $this->get(route('filament-content.blog.show', 'team-post'))
            ->assertOk()
            ->assertSee('Editorial Team');
    }

    public function test_custom_author_name_works_without_linked_user(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'guest-post',
            'title' => 'Guest Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => [
                'author_name' => 'Jane Doe',
                'body' => '<p>Post body.</p>',
            ],
        ]);

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('Jane Doe');

        $this->get(route('filament-content.blog.show', 'guest-post'))
            ->assertOk()
            ->assertSee('Jane Doe');
    }

    public function test_structured_data_uses_resolved_author_name(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'seo-author-post',
            'title' => 'SEO Author Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['author_name' => 'Schema Author'],
        ]);

        $post = ContentEntry::query()->where('slug', 'seo-author-post')->first();

        $this->assertSame('Schema Author', $post->structuredData()['author']['name']);
    }
}
