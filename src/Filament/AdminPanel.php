<?php

namespace Xentixar\FilamentContent\Filament;

class AdminPanel
{
    public static function navigationGroup(): string
    {
        return (string) config('filament-content.admin.navigation_group', 'Filament Content');
    }

    public static function routePrefix(): string
    {
        return trim((string) config('filament-content.admin.route_prefix', 'content'), '/');
    }

    public static function prefixedSlug(string $slug): string
    {
        $prefix = static::routePrefix();

        return $prefix === '' ? $slug : $prefix.'/'.$slug;
    }
}
