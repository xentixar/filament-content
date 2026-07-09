<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\ContentEntry;

trait ManagesContentEntry
{
    use RedirectsToResourceIndex;

    /** @var array<string, array<int>> */
    protected array $pendingTaxonomyIds = [];

    protected bool $shouldSyncTaxonomies = false;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->pendingTaxonomyIds = $this->extractTaxonomyIds($data);
        $data['content_type'] = static::getResource()::getContentTypeSlug();
        $data['author_id'] ??= auth()->id();

        if (FilamentContent::modules()->enabled('localization')) {
            $data['locale'] ??= FilamentContent::locale()->default();
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->syncTaxonomies($this->contentEntryRecord(), $this->pendingTaxonomyIds);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($this->record instanceof ContentEntry) {
            foreach (FilamentContent::taxonomies()->all() as $taxonomy) {
                $slug = $taxonomy::slug();
                $data["{$slug}_ids"] = $this->record->termIdsForTaxonomy($slug);
            }
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($this->record instanceof ContentEntry && $this->record->exists) {
            $this->record->storeRevision();
        }

        if (! empty($data['remove_password'])) {
            $data['password'] = null;
        }

        unset($data['remove_password']);

        $this->pendingTaxonomyIds = $this->extractTaxonomyIds($data);

        return $data;
    }

    protected function afterSave(): void
    {
        if ($this->shouldSyncTaxonomies) {
            $this->syncTaxonomies($this->contentEntryRecord(), $this->pendingTaxonomyIds);
            $this->shouldSyncTaxonomies = false;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, array<int>>
     */
    protected function extractTaxonomyIds(array &$data): array
    {
        $ids = [];

        foreach (FilamentContent::taxonomies()->all() as $taxonomy) {
            $key = $taxonomy::slug().'_ids';

            if (! array_key_exists($key, $data)) {
                continue;
            }

            $this->shouldSyncTaxonomies = true;
            $ids[$taxonomy::slug()] = array_values(array_filter($data[$key] ?? []));
            unset($data[$key]);
        }

        return $ids;
    }

    /** @param  array<string, array<int>>  $taxonomyIds */
    protected function syncTaxonomies(ContentEntry $entry, array $taxonomyIds): void
    {
        foreach ($taxonomyIds as $taxonomy => $termIds) {
            $entry->syncTaxonomyTerms($taxonomy, $termIds);
        }
    }

    protected function contentEntryRecord(): ContentEntry
    {
        $record = $this->record ?? null;

        if (! $record instanceof ContentEntry) {
            throw new \LogicException('Expected a content entry record.');
        }

        return $record;
    }
}
