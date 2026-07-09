<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\ContentRevision;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;

class RevisionTest extends TestCase
{
    public function test_store_revision_snapshots_entry_state(): void
    {
        $entry = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'draft',
            'data' => ['excerpt' => 'Original excerpt.'],
            'seo' => ['meta_title' => 'Original SEO'],
        ]);

        $revision = $entry->storeRevision();

        $this->assertInstanceOf(ContentRevision::class, $revision);
        $this->assertSame('Hello World', $revision->title);
        $this->assertSame('draft', $revision->status);
        $this->assertSame('Original excerpt.', $revision->data['excerpt']);
        $this->assertSame('Original SEO', $revision->seo['meta_title']);
    }

    public function test_restore_revision_updates_entry(): void
    {
        $entry = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Updated Title',
            'status' => 'published',
            'data' => ['excerpt' => 'Updated excerpt.'],
        ]);

        $revision = ContentRevision::query()->create([
            'content_entry_id' => $entry->id,
            'title' => 'Original Title',
            'status' => 'draft',
            'data' => ['excerpt' => 'Original excerpt.'],
            'seo' => ['meta_title' => 'Restored SEO'],
        ]);

        $entry->restoreFromRevision($revision);
        $entry->refresh();

        $this->assertSame('Original Title', $entry->title);
        $this->assertSame('draft', $entry->status->value);
        $this->assertSame('Original excerpt.', $entry->excerpt());
        $this->assertSame('Restored SEO', $entry->seo['meta_title']);
    }

    public function test_restore_revision_restores_categories_and_tags(): void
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
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'draft',
        ]);

        $entry->syncTaxonomyTerms(Category::slug(), [$category->id]);
        $entry->syncTaxonomyTerms(Tag::slug(), [$tag->id]);

        $revision = ContentRevision::query()->create([
            'content_entry_id' => $entry->id,
            'title' => 'Hello World',
            'status' => 'draft',
            'taxonomy_terms' => [
                Category::slug() => [$category->id],
                Tag::slug() => [$tag->id],
            ],
        ]);

        $entry->syncTaxonomyTerms(Category::slug(), []);
        $entry->syncTaxonomyTerms(Tag::slug(), []);

        $entry->restoreFromRevision($revision);

        $this->assertSame([$category->id], $entry->termIdsForTaxonomy(Category::slug()));
        $this->assertSame([$tag->id], $entry->termIdsForTaxonomy(Tag::slug()));
    }

    public function test_revisions_are_pruned_to_configured_limit(): void
    {
        config()->set('filament-content.revisions.limit', 2);

        $entry = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'draft',
        ]);

        foreach (range(1, 3) as $index) {
            ContentRevision::query()->create([
                'content_entry_id' => $entry->id,
                'title' => "Revision {$index}",
                'status' => 'draft',
                'created_at' => now()->subMinutes(4 - $index),
                'updated_at' => now()->subMinutes(4 - $index),
            ]);
        }

        $entry->pruneRevisions();

        $this->assertSame(2, $entry->revisions()->count());
        $this->assertSame(
            ['Revision 2', 'Revision 3'],
            $entry->revisions()->oldest()->pluck('title')->all(),
        );
    }
}
