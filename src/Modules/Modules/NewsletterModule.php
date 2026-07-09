<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Http\Controllers\NewsletterController;
use Xentixar\FilamentContent\Modules\BaseModule;

class NewsletterModule extends BaseModule
{
    public static function name(): string
    {
        return 'newsletter';
    }

    public function boot(): void
    {
        Route::middleware(config('filament-content.frontend.middleware', ['web']))
            ->prefix(config('filament-content.frontend.route_prefix', 'blog'))
            ->name('filament-content.')
            ->group(function (): void {
                Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
                    ->name('newsletter.subscribe');

                Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])
                    ->name('newsletter.unsubscribe')
                    ->where('token', '[0-9a-f\-]+');
            });
    }
}
