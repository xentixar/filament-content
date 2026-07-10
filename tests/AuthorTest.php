<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\Author;
use Xentixar\FilamentContent\Models\ContentEntry;

class AuthorTest extends TestCase
{
    public function test_selected_author_name_is_shown_on_frontend(): void
    {
        $author = Author::query()->create([
            'name' => 'Jane Doe',
            'bio' => 'Writes about Laravel.',
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'authored-post',
            'title' => 'Authored Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'author_id' => $author->id,
            'data' => ['body' => '<p>Post body.</p>'],
        ]);

        $post = ContentEntry::query()->where('slug', 'authored-post')->first();

        $this->assertSame('Jane Doe', $post->authorName());
        $this->assertSame('Writes about Laravel.', $post->authorBio());
        $this->assertSame('JD', $post->authorInitials());

        $this->get(route('filament-content.blog.show', 'authored-post'))
            ->assertOk()
            ->assertSee('About the author')
            ->assertSee('author-section__avatar', false)
            ->assertSee('JD', false)
            ->assertSee('Jane Doe')
            ->assertSee('Writes about Laravel.');
    }

    public function test_post_without_author_shows_no_author_name(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'anonymous-post',
            'title' => 'Anonymous Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['body' => '<p>Post body.</p>'],
        ]);

        $post = ContentEntry::query()->where('slug', 'anonymous-post')->first();

        $this->assertNull($post->authorName());
        $this->assertNull($post->authorBio());

        $this->get(route('filament-content.blog.show', 'anonymous-post'))
            ->assertOk()
            ->assertDontSee('About the author');
    }

    public function test_structured_data_uses_resolved_author_name(): void
    {
        $author = Author::query()->create([
            'name' => 'Schema Author',
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'seo-author-post',
            'title' => 'SEO Author Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'author_id' => $author->id,
        ]);

        $post = ContentEntry::query()->where('slug', 'seo-author-post')->first();

        $this->assertSame('Schema Author', $post->structuredData()['author']['name']);
    }
}
