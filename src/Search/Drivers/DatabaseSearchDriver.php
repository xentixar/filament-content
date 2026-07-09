<?php

namespace Xentixar\FilamentContent\Search\Drivers;

use Illuminate\Database\Eloquent\Builder;
use Xentixar\FilamentContent\Contracts\SearchDriver;
use Xentixar\FilamentContent\Models\ContentEntry;

class DatabaseSearchDriver implements SearchDriver
{
    public static function name(): string
    {
        return 'database';
    }

    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder
    {
        $builder = ContentEntry::query()
            ->published()
            ->whereNull('password')
            ->forLocale($locale);

        if ($contentType !== null) {
            $builder->ofType($contentType);
        }

        $query = trim($query);

        if ($query === '') {
            return $builder->whereRaw('0 = 1');
        }

        $like = '%'.addcslashes($query, '%_\\').'%';

        return $builder->where(function (Builder $builder) use ($like): void {
            $builder
                ->where('title', 'like', $like)
                ->orWhere('slug', 'like', $like)
                ->orWhere('data->excerpt', 'like', $like)
                ->orWhere('data->body', 'like', $like)
                ->orWhere('data->blocks', 'like', $like);
        });
    }
}
