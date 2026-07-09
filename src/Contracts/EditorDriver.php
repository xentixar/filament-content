<?php

namespace Xentixar\FilamentContent\Contracts;

interface EditorDriver
{
    public static function name(): string;

    public function configure(mixed $component): mixed;
}
