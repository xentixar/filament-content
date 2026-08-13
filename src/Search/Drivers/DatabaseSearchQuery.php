<?php

namespace Xentixar\FilamentContent\Search\Drivers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\ContentEntry;

class DatabaseSearchQuery
{
    /**
     * @return Builder<ContentEntry>
     */
    public function apply(string $query, ?string $contentType = null, ?string $locale = null): Builder
    {
        $builder = ContentEntry::query()
            ->published()
            ->forLocale($locale);

        if (FilamentContent::modules()->enabled('password_protection')) {
            $builder->whereNull('password');
        }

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
                ->orWhere(DB::raw('json_extract(data, "$.excerpt")'), 'like', $like)
                ->orWhere(DB::raw('json_extract(data, "$.body")'), 'like', $like)
                ->orWhere(DB::raw('json_extract(data, "$.blocks")'), 'like', $like);
        });
    }
}
