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

    /**
     * @return Builder<ContentEntry>
     */
    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder
    {
        return app(DatabaseSearchQuery::class)->apply($query, $contentType, $locale);
    }
}
