<?php

use Illuminate\Support\Facades\Route;
use Xentixar\FilamentContent\Facades\FilamentContent;

if (! FilamentContent::modules()->enabled('api')) {
    return;
}

Route::middleware(config('filament-content.api.middleware', ['api']))
    ->prefix(config('filament-content.api.prefix', 'api/content'))
    ->name('filament-content.api.')
    ->group(function (): void {
        // API routes will be registered by the ApiModule.
    });
