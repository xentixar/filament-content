<?php

namespace Xentixar\FilamentContent\Taxonomies;

use Illuminate\Support\Collection;
use InvalidArgumentException;
use Xentixar\FilamentContent\Contracts\Taxonomy;

class TaxonomyRegistry
{
    /** @var Collection<string, Taxonomy> */
    protected Collection $taxonomies;

    public function __construct()
    {
        $this->taxonomies = collect();

        foreach (config('filament-content.taxonomies', []) as $class) {
            $this->register($class);
        }
    }

    public function register(string $class): void
    {
        if (! is_subclass_of($class, Taxonomy::class)) {
            throw new InvalidArgumentException("{$class} must implement ".Taxonomy::class);
        }

        $this->taxonomies->put($class::slug(), app($class));
    }

    public function get(string $slug): ?Taxonomy
    {
        return $this->taxonomies->get($slug);
    }

    /** @return Collection<string, Taxonomy> */
    public function all(): Collection
    {
        return $this->taxonomies;
    }
}
