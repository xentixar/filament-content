<?php

namespace Xentixar\FilamentContent\Contracts;

interface Module
{
    public static function name(): string;

    public function register(): void;

    public function boot(): void;
}
