<?php

namespace Xentixar\FilamentContent\Search\Drivers;

use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;
use Laravel\Scout\Searchable;
use Xentixar\FilamentContent\Contracts\SearchDriver;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\ScoutContentEntry;

class ScoutSearchDriver implements SearchDriver
{
    public static function name(): string
    {
        return 'scout';
    }

    /**
     * @return Builder<ContentEntry>
     */
    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder
    {
        if (! trait_exists(Searchable::class)) {
            throw new InvalidArgumentException(
                'The scout search driver requires laravel/scout. Run: composer require laravel/scout',
            );
        }

        $base = ContentEntry::query()
            ->published()
            ->forLocale($locale);

        if (FilamentContent::modules()->enabled('password_protection')) {
            $base->whereNull('password');
        }

        if ($contentType !== null) {
            $base->ofType($contentType);
        }

        $query = trim($query);

        if ($query === '') {
            return $base->whereRaw('0 = 1');
        }

        $ids = ScoutContentEntry::search($query)->get()->pluck('id');

        if ($ids->isEmpty()) {
            return $base->whereRaw('0 = 1');
        }

        return $base->whereIn('content_entries.id', $ids);
    }
}
