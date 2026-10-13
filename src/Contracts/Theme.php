<?php

namespace Xentixar\FilamentContent\Contracts;

interface Theme
{
    public static function name(): string;

    public function layout(string $name): string;

    /** @return view-string */
    public function page(string $name): string;

    public function component(string $name): string;

    /** @return array<int, string> */
    public function assets(): array;
}
