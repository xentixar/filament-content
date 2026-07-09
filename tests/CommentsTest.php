<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Enums\CommentStatus;
use Xentixar\FilamentContent\Models\ContentComment;
use Xentixar\FilamentContent\Models\ContentEntry;

class CommentsTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.frontend', true);
        $app['config']->set('filament-content.modules.comments', true);
        $app['config']->set('filament-content.comments.moderation', true);
        $app['config']->set('filament-content.comments.guest', true);
    }

    public function test_guest_can_submit_comment_for_moderation(): void
    {
        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'commentable-post',
            'title' => 'Commentable Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['body' => '<p>Post body.</p>'],
        ]);

        $this->post(route('filament-content.blog.comments.store', 'commentable-post'), [
            'author_name' => 'Jane Reader',
            'author_email' => 'jane@example.com',
            'body' => 'Great article!',
        ])->assertRedirect(route('filament-content.blog.show', 'commentable-post'))
            ->assertSessionHas('comment_status', 'Comment submitted for moderation.');

        $this->assertDatabaseHas('content_comments', [
            'content_entry_id' => $post->id,
            'author_name' => 'Jane Reader',
            'author_email' => 'jane@example.com',
            'body' => 'Great article!',
            'status' => CommentStatus::Pending->value,
        ]);
    }

    public function test_approved_comments_are_visible_on_post_page(): void
    {
        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'commentable-post',
            'title' => 'Commentable Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['body' => '<p>Post body.</p>'],
        ]);

        ContentComment::query()->create([
            'content_entry_id' => $post->id,
            'author_name' => 'Jane Reader',
            'author_email' => 'jane@example.com',
            'body' => 'Visible comment.',
            'status' => CommentStatus::Approved,
        ]);

        ContentComment::query()->create([
            'content_entry_id' => $post->id,
            'author_name' => 'Spammer',
            'author_email' => 'spam@example.com',
            'body' => 'Hidden pending comment.',
            'status' => CommentStatus::Pending,
        ]);

        $this->get(route('filament-content.blog.show', 'commentable-post'))
            ->assertOk()
            ->assertSee('Visible comment.')
            ->assertDontSee('Hidden pending comment.')
            ->assertSee('Post comment');
    }

    public function test_comments_are_auto_approved_when_moderation_is_disabled(): void
    {
        config(['filament-content.comments.moderation' => false]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'commentable-post',
            'title' => 'Commentable Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->post(route('filament-content.blog.comments.store', 'commentable-post'), [
            'author_name' => 'Jane Reader',
            'author_email' => 'jane@example.com',
            'body' => 'Instant comment.',
        ])->assertSessionHas('comment_status', 'Comment posted.');

        $this->get(route('filament-content.blog.show', 'commentable-post'))
            ->assertOk()
            ->assertSee('Instant comment.');

        $this->assertDatabaseHas('content_comments', [
            'body' => 'Instant comment.',
            'status' => CommentStatus::Approved->value,
        ]);
    }
}
