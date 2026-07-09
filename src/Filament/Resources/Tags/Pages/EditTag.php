<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Xentixar\FilamentContent\Filament\Resources\Concerns\RedirectsToResourceIndex;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;

class EditTag extends EditRecord
{
    use RedirectsToResourceIndex;

    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
