<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\View;
use Xentixar\FilamentContent\Modules\BaseModule;
use Xentixar\FilamentContent\Themes\ThemeAppearance;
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
        $appearance = app(ThemeAppearance::class);

        foreach ($registry->all() as $registeredTheme) {
            View::addNamespace(
                'filament-content-themes.'.$registeredTheme::name(),
                $registry->pathFor($registeredTheme),
            );
        }

        View::share('fcTheme', $theme);
        View::share('fcAppearance', $appearance);
    }
}
