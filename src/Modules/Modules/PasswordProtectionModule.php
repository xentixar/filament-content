<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Http\Controllers\BlogPostController;
use Xentixar\FilamentContent\Modules\BaseModule;

class PasswordProtectionModule extends BaseModule
{
    public static function name(): string
    {
        return 'password_protection';
    }

    public function boot(): void
    {
        Route::middleware(config('filament-content.frontend.middleware', ['web']))
            ->prefix(config('filament-content.frontend.route_prefix', 'blog'))
            ->name('filament-content.')
            ->group(function (): void {
                Route::post('/{slug}/unlock', [BlogPostController::class, 'unlock'])
                    ->name('blog.unlock')
                    ->where('slug', '[a-z0-9\-]+');
            });
    }
}
