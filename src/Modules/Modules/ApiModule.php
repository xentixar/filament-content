<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Http\Controllers\Api\BlogPostController;
use Xentixar\FilamentContent\Http\Controllers\Api\SearchController;
use Xentixar\FilamentContent\Modules\BaseModule;

class ApiModule extends BaseModule
{
    public static function name(): string
    {
        return 'api';
    }

    public function boot(): void
    {
        Route::middleware(config('filament-content.api.middleware', ['api']))
            ->prefix(config('filament-content.api.prefix', 'api/content'))
            ->name('filament-content.api.')
            ->group(function (): void {
                if (FilamentContent::modules()->enabled('search')) {
                    Route::get('/search', [SearchController::class, 'index'])->name('search');
                }

                Route::get('/posts', [BlogPostController::class, 'index'])->name('posts.index');
                Route::get('/posts/{slug}', [BlogPostController::class, 'show'])
                    ->name('posts.show')
                    ->where('slug', '[a-z0-9\-]+');

                if (config('filament-content.api.write', false)) {
                    Route::middleware(config('filament-content.api.write_middleware', ['auth']))
                        ->group(function (): void {
                            Route::post('/posts', [BlogPostController::class, 'store'])->name('posts.store');
                            Route::put('/posts/{slug}', [BlogPostController::class, 'update'])
                                ->name('posts.update')
                                ->where('slug', '[a-z0-9\-]+');
                            Route::delete('/posts/{slug}', [BlogPostController::class, 'destroy'])
                                ->name('posts.destroy')
                                ->where('slug', '[a-z0-9\-]+');
                        });
                }
            });
    }
}
