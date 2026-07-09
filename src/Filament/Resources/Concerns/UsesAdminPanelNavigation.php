<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

use Filament\Panel;
use Xentixar\FilamentContent\Filament\AdminPanel;

trait UsesAdminPanelNavigation
{
    public static function getNavigationGroup(): ?string
    {
        return AdminPanel::navigationGroup();
    }

    public static function getSlug(?Panel $panel = null): string
    {
        $slug = app()->bound('filament')
            ? parent::getSlug($panel)
            : static::getDefaultSlug();

        return AdminPanel::prefixedSlug($slug);
    }
}
