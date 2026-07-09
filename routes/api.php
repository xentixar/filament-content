<?php

use Xentixar\FilamentContent\Facades\FilamentContent;

if (! FilamentContent::modules()->enabled('api')) {
    return;
}

// API routes are registered by ApiModule.
