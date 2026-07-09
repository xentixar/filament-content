<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Http\Controllers\BlogPostController;
use Xentixar\FilamentContent\Http\Controllers\SearchController;
use Xentixar\FilamentContent\Http\Controllers\ThemeController;
use Xentixar\FilamentContent\Modules\BaseModule;

class FrontendModule extends BaseModule
{
    public static function name(): string
    {
        return 'frontend';
    }

    public function boot(): void
    {
        Route::middleware(config('filament-content.frontend.middleware', ['web']))
            ->prefix(config('filament-content.frontend.route_prefix', 'blog'))
            ->name('filament-content.')
            ->group(function (): void {
                Route::get('/', [BlogPostController::class, 'index'])->name('blog.index');

                if (FilamentContent::modules()->enabled('themes') && config('filament-content.appearance.switcher', true)) {
                    Route::post('/theme/appearance', [ThemeController::class, 'appearance'])
                        ->name('blog.theme.appearance');
                }
                Route::get('/category/{slug}', [BlogPostController::class, 'categoryArchive'])
                    ->name('taxonomy.category')
                    ->where('slug', '[a-z0-9\-]+');
                Route::get('/tag/{slug}', [BlogPostController::class, 'tagArchive'])
                    ->name('taxonomy.tag')
                    ->where('slug', '[a-z0-9\-]+');

                if (FilamentContent::modules()->enabled('search')) {
                    Route::get('/search', [SearchController::class, 'index'])->name('blog.search');
                }

                Route::post('/{slug}/unlock', [BlogPostController::class, 'unlock'])
                    ->name('blog.unlock')
                    ->where('slug', '[a-z0-9\-]+');
                Route::get('/{slug}', [BlogPostController::class, 'show'])
                    ->name('blog.show')
                    ->where('slug', '[a-z0-9\-]+');
            });
    }
}
