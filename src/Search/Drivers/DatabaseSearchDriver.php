<?php

namespace Xentixar\FilamentContent\Search\Drivers;

use Illuminate\Database\Eloquent\Builder;
use Xentixar\FilamentContent\Contracts\SearchDriver;

class DatabaseSearchDriver implements SearchDriver
{
    public static function name(): string
    {
        return 'database';
    }

    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder
    {
        return app(DatabaseSearchQuery::class)->apply($query, $contentType, $locale);
    }
}
