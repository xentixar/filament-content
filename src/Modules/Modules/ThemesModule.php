<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\View;
use Xentixar\FilamentContent\Modules\BaseModule;
use Xentixar\FilamentContent\Themes\ThemeRegistry;

class ThemesModule extends BaseModule
{
    public static function name(): string
    {
        return 'themes';
    }

    public function boot(): void
    {
        $registry = app(ThemeRegistry::class);
        $theme = $registry->active();

        View::addNamespace(
            'filament-content-themes.'.$theme::name(),
            $registry->pathFor($theme),
        );
    }
}
