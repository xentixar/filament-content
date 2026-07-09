<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

trait RedirectsToResourceIndex
{
    protected function getRedirectUrl(): string
    {
        return $this->getResourceUrl('index');
    }
}
