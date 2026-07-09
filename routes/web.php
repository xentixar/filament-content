<?php

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Facades\FilamentContent;

if (! FilamentContent::modules()->enabled('frontend')) {
    return;
}

Route::middleware(config('filament-content.frontend.middleware', ['web']))
    ->prefix(config('filament-content.frontend.route_prefix', ''))
    ->name('filament-content.')
    ->group(function (): void {
        Route::view('/', 'filament-content::frontend.home')->name('home');
    });
