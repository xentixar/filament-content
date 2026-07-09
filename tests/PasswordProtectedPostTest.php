<?php

namespace Xentixar\FilamentContent\Tests;

use Illuminate\Support\Facades\Hash;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;

class PasswordProtectedPostTest extends TestCase
{
    public function test_password_protected_post_shows_password_form(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
            'data' => [
                'excerpt' => 'Hidden excerpt.',
                'body' => '<p>Hidden body.</p>',
            ],
        ]);

        $this->get(route('filament-content.blog.show', 'secret-post'))
            ->assertOk()
            ->assertSee('Secret Post')
            ->assertSee('password protected', false)
            ->assertDontSee('Hidden body.');
    }

    public function test_correct_password_unlocks_post(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
            'data' => ['body' => '<p>Hidden body.</p>'],
        ]);

        $this->post(route('filament-content.blog.unlock', 'secret-post'), [
            'password' => 'secret',
        ])->assertRedirect(route('filament-content.blog.show', 'secret-post'));

        $this->get(route('filament-content.blog.show', 'secret-post'))
            ->assertOk()
            ->assertSee('Hidden body.');
    }

    public function test_wrong_password_shows_error(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
        ]);

        $this->from(route('filament-content.blog.show', 'secret-post'))
            ->post(route('filament-content.blog.unlock', 'secret-post'), [
                'password' => 'wrong',
            ])
            ->assertRedirect(route('filament-content.blog.show', 'secret-post'))
            ->assertSessionHasErrors('password');
    }

    public function test_password_is_hashed_when_set(): void
    {
        $entry = new ContentEntry;
        $entry->password = 'secret';

        $this->assertTrue(Hash::check('secret', $entry->password));
    }

    public function test_index_hides_excerpt_for_password_protected_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'secret-post',
            'title' => 'Secret Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'password' => 'secret',
            'data' => ['excerpt' => 'Hidden excerpt.'],
        ]);

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('Secret Post')
            ->assertSee('Password protected', false)
            ->assertDontSee('Hidden excerpt.');
    }
}
