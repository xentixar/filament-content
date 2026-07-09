<?php

namespace Xentixar\FilamentContent\Search;

use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;
use Xentixar\FilamentContent\Contracts\SearchDriver;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Search\Drivers\DatabaseSearchDriver;

class SearchManager
{
    /** @var array<string, class-string<SearchDriver>> */
    protected array $drivers = [
        'database' => DatabaseSearchDriver::class,
        'scout' => 'Xentixar\FilamentContent\Search\Drivers\ScoutSearchDriver',
        'meilisearch' => 'Xentixar\FilamentContent\Search\Drivers\ScoutSearchDriver',
        'algolia' => 'Xentixar\FilamentContent\Search\Drivers\ScoutSearchDriver',
    ];

    public function driver(?string $name = null): SearchDriver
    {
        $name ??= (string) config('filament-content.search.driver', 'database');

        $class = $this->drivers[$name] ?? null;

        if ($class === null) {
            throw new InvalidArgumentException("Search driver [{$name}] is not registered.");
        }

        return app($class);
    }

    /**
     * @return Builder<ContentEntry>
     */
    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder
    {
        return $this->driver()->search($query, $contentType, $locale);
    }
}
