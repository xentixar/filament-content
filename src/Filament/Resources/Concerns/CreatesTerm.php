<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

trait CreatesTerm
{
    use RedirectsToResourceIndex;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['taxonomy'] = static::getResource()::getTaxonomySlug();

        return $data;
    }
}
