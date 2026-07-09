<?php

use Xentixar\FilamentContent\Facades\FilamentContent;

if (! FilamentContent::modules()->enabled('frontend')) {
    return;
}

// Blog routes are registered by FrontendModule.
