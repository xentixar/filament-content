<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\Filament\Resources\Categories\CategoryResource;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;
use Xentixar\FilamentContent\Taxonomies\TaxonomyRegistry;

class TaxonomyTest extends TestCase
{
    public function test_taxonomies_are_registered_by_default(): void
    {
        $registry = app(TaxonomyRegistry::class);

        $this->assertTrue($registry->has('category'));
        $this->assertTrue($registry->has('tag'));
        $this->assertSame(
            [CategoryResource::class, TagResource::class],
            $registry->resources(),
        );
    }

    public function test_terms_can_be_scoped_by_taxonomy(): void
    {
        Term::query()->create([
            'taxonomy' => Category::slug(),
            'slug' => 'news',
            'name' => 'News',
        ]);

        Term::query()->create([
            'taxonomy' => Tag::slug(),
            'slug' => 'laravel',
            'name' => 'Laravel',
        ]);

        $this->assertSame(1, Term::query()->forTaxonomy(Category::slug())->count());
        $this->assertSame(1, Term::query()->forTaxonomy(Tag::slug())->count());
    }

    public function test_content_entry_syncs_taxonomy_terms_without_removing_others(): void
    {
        $category = Term::query()->create([
            'taxonomy' => Category::slug(),
            'slug' => 'news',
            'name' => 'News',
        ]);

        $tag = Term::query()->create([
            'taxonomy' => Tag::slug(),
            'slug' => 'laravel',
            'name' => 'Laravel',
        ]);

        $entry = ContentEntry::query()->create([
            'content_type' => 'blog_post',
            'slug' => 'hello',
            'title' => 'Hello',
            'status' => 'draft',
        ]);

        $entry->syncTaxonomyTerms(Category::slug(), [$category->id]);
        $entry->syncTaxonomyTerms(Tag::slug(), [$tag->id]);

        $this->assertSame([$category->id, $tag->id], $entry->terms()->pluck('content_terms.id')->sort()->values()->all());

        $entry->syncTaxonomyTerms(Category::slug(), []);

        $this->assertSame([$tag->id], $entry->terms()->pluck('content_terms.id')->all());
    }
}
