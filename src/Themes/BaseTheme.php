<?php

namespace Xentixar\FilamentContent\Themes;

use Xentixar\FilamentContent\Contracts\Theme;

abstract class BaseTheme implements Theme
{
    public function layout(string $name): string
    {
        return $this->viewNamespace().'::layouts.'.$name;
    }

    public function page(string $name): string
    {
        return $this->viewNamespace().'::pages.'.$name;
    }

    public function component(string $name): string
    {
        return $this->viewNamespace().'::components.'.$name;
    }

    /** @return array<int, string> */
    public function assets(): array
    {
        return [];
    }

    protected function viewNamespace(): string
    {
        return 'filament-content-themes.'.static::name();
    }
}
