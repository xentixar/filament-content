<?php

namespace Xentixar\FilamentContent\Themes;

use Illuminate\Support\Collection;
use InvalidArgumentException;
use Xentixar\FilamentContent\Contracts\Theme;

class ThemeRegistry
{
    /** @var Collection<string, Theme> */
    protected Collection $themes;

    public function __construct()
    {
        $this->themes = collect();

        foreach (config('filament-content.themes', []) as $class) {
            $this->register($class);
        }
    }

    public function register(string $class): void
    {
        if (! is_subclass_of($class, Theme::class)) {
            throw new InvalidArgumentException("{$class} must implement ".Theme::class);
        }

        $this->themes->put($class::name(), app($class));
    }

    public function get(string $name): ?Theme
    {
        return $this->themes->get($name);
    }

    public function active(): Theme
    {
        $name = (string) config('filament-content.theme', 'default');

        return $this->get($name) ?? $this->get('default') ?? throw new InvalidArgumentException('No default theme registered.');
    }

    public function pathFor(Theme $theme): string
    {
        $name = $theme::name();

        if (function_exists('resource_path')) {
            $published = resource_path("views/vendor/filament-content/themes/{$name}");

            if (is_file($published.'/layouts/app.blade.php')) {
                return $published;
            }
        }

        return dirname(__DIR__, 2)."/resources/themes/{$name}/views";
    }

    /** @return Collection<string, Theme> */
    public function all(): Collection
    {
        return $this->themes;
    }
}
