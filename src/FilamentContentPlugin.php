<?php

namespace Xentixar\FilamentContent;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Xentixar\FilamentContent\Facades\FilamentContent;

class FilamentContentPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'filament-content';
    }

    public function register(Panel $panel): void
    {
        $panel->navigationGroups([
            'Content',
        ]);

        $resources = [
            ...FilamentContent::contentTypes()->resources(),
            ...FilamentContent::taxonomies()->resources(),
        ];

        if ($resources !== []) {
            $panel->resources($resources);
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
