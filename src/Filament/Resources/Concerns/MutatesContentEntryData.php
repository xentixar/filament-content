<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

trait MutatesContentEntryData
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['content_type'] = static::getResource()::getContentTypeSlug();
        $data['author_id'] ??= auth()->id();

        return $data;
    }
}
