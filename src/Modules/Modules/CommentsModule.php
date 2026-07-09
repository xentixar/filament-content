<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Http\Controllers\CommentController;
use Xentixar\FilamentContent\Modules\BaseModule;

class CommentsModule extends BaseModule
{
    public static function name(): string
    {
        return 'comments';
    }

    public function boot(): void
    {
        Route::middleware(config('filament-content.frontend.middleware', ['web']))
            ->prefix(config('filament-content.frontend.route_prefix', 'blog'))
            ->name('filament-content.')
            ->group(function (): void {
                Route::post('/{slug}/comments', [CommentController::class, 'store'])
                    ->name('blog.comments.store')
                    ->where('slug', '[a-z0-9\-]+');
            });
    }
}
