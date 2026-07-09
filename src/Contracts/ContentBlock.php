<?php

namespace Xentixar\FilamentContent\Contracts;

use Filament\Forms\Components\Builder\Block;

interface ContentBlock
{
    public static function name(): string;

    public static function label(): string;

    public function filamentBlock(): Block;

    /** @param  array<string, mixed>  $data */
    public function render(array $data): string;
}
