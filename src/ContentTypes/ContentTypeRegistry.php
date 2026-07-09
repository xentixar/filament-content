<?php

namespace Xentixar\FilamentContent\ContentTypes;

use Illuminate\Support\Collection;
use InvalidArgumentException;
use Xentixar\FilamentContent\Contracts\ContentType;

class ContentTypeRegistry
{
    /** @var Collection<string, ContentType> */
    protected Collection $types;

    public function __construct()
    {
        $this->types = collect();

        foreach (config('filament-content.content_types', []) as $class) {
            $this->register($class);
        }
    }

    public function register(string $class): void
    {
        if (! is_subclass_of($class, ContentType::class)) {
            throw new InvalidArgumentException("{$class} must implement ".ContentType::class);
        }

        $this->types->put($class::slug(), app($class));
    }

    public function get(string $slug): ?ContentType
    {
        return $this->types->get($slug);
    }

    /** @return Collection<string, ContentType> */
    public function all(): Collection
    {
        return $this->types;
    }

    public function has(string $slug): bool
    {
        return $this->types->has($slug);
    }

    /** @return array<int, class-string> */
    public function resources(): array
    {
        return $this->types
            ->map(fn (ContentType $type) => $type::resource())
            ->unique()
            ->values()
            ->all();
    }
}
