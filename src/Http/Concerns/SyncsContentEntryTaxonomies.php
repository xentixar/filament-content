<?php

namespace Xentixar\FilamentContent\Http\Concerns;

use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\ContentEntry;

trait SyncsContentEntryTaxonomies
{
    /** @param  array<string, mixed>  $data */
    protected function syncTaxonomies(ContentEntry $entry, array $data): void
    {
        foreach (FilamentContent::taxonomies()->all() as $taxonomy) {
            $slug = $taxonomy::slug();
            $key = "{$slug}_ids";

            if (! array_key_exists($key, $data)) {
                continue;
            }

            $entry->syncTaxonomyTerms($slug, array_values(array_filter($data[$key] ?? [])));
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function entryAttributes(array $data): array
    {
        $keys = [
            'title',
            'slug',
            'status',
            'data',
            'seo',
            'published_at',
            'scheduled_at',
            'locale',
            'author_id',
        ];

        if (FilamentContent::modules()->enabled('password_protection')) {
            $keys[] = 'password';
        }

        return collect($data)->only($keys)->all();
    }
}
