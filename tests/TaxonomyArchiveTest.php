<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;

class TaxonomyArchiveTest extends TestCase
{
    public function test_category_archive_lists_matching_published_posts(): void
    {
        $category = Term::query()->create([
            'taxonomy' => Category::slug(),
            'slug' => 'news',
            'name' => 'News',
            'description' => 'Latest news.',
        ]);

        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $other = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'other-post',
            'title' => 'Other Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $post->syncTaxonomyTerms(Category::slug(), [$category->id]);

        $this->get(route('filament-content.taxonomy.category', 'news'))
            ->assertOk()
            ->assertSee('News')
            ->assertSee('Latest news.')
            ->assertSee('Hello World')
            ->assertDontSee('Other Post');
    }

    public function test_tag_archive_lists_matching_published_posts(): void
    {
        $tag = Term::query()->create([
            'taxonomy' => Tag::slug(),
            'slug' => 'laravel',
            'name' => 'Laravel',
        ]);

        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $post->syncTaxonomyTerms(Tag::slug(), [$tag->id]);

        $this->get(route('filament-content.taxonomy.tag', 'laravel'))
            ->assertOk()
            ->assertSee('Laravel')
            ->assertSee('Hello World');
    }

    public function test_term_url_points_to_archive_page(): void
    {
        $category = Term::query()->create([
            'taxonomy' => Category::slug(),
            'slug' => 'news',
            'name' => 'News',
        ]);

        $this->assertSame(
            route('filament-content.taxonomy.category', 'news'),
            $category->url(),
        );
    }

    public function test_unknown_category_returns_not_found(): void
    {
        $this->get(route('filament-content.taxonomy.category', 'missing'))
            ->assertNotFound();
    }
}
