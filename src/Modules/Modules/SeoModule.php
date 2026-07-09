<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Http\Controllers\SitemapController;
use Xentixar\FilamentContent\Modules\BaseModule;

class SeoModule extends BaseModule
{
    public static function name(): string
    {
        return 'seo';
    }

    public function boot(): void
    {
        if (! FilamentContent::modules()->enabled('frontend')) {
            return;
        }

        if (! config('filament-content.seo.sitemap', true)) {
            return;
        }

        Route::middleware(['web'])
            ->get(config('filament-content.seo.sitemap_path', 'sitemap.xml'), [SitemapController::class, 'index'])
            ->name('filament-content.sitemap');
    }
}
