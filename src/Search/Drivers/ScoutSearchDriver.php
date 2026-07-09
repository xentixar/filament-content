<?php

namespace Xentixar\FilamentContent\Search\Drivers;

use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;
use Laravel\Scout\Searchable;
use Xentixar\FilamentContent\Contracts\SearchDriver;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\ScoutContentEntry;

class ScoutSearchDriver implements SearchDriver
{
    public static function name(): string
    {
        return 'scout';
    }

    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder
    {
        if (! trait_exists(Searchable::class)) {
            throw new InvalidArgumentException(
                'The scout search driver requires laravel/scout. Run: composer require laravel/scout',
            );
        }

        $base = ContentEntry::query()
            ->published()
            ->whereNull('password')
            ->forLocale($locale);

        if ($contentType !== null) {
            $base->ofType($contentType);
        }

        $query = trim($query);

        if ($query === '') {
            return $base->whereRaw('0 = 1');
        }

        $ids = ScoutContentEntry::search($query)
            ->query(fn (Builder $builder) => $builder
                ->published()
                ->whereNull('password')
                ->forLocale($locale)
                ->when($contentType !== null, fn (Builder $builder) => $builder->ofType($contentType)))
            ->get()
            ->pluck('id');

        if ($ids->isEmpty()) {
            return $base->whereRaw('0 = 1');
        }

        return $base->whereIn('content_entries.id', $ids);
    }
}
