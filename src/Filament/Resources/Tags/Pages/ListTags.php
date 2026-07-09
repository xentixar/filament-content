<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;
use Xentixar\FilamentContent\Filament\StandardActions;

class ListTags extends ListRecords
{
    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StandardActions::create(CreateAction::make()),
        ];
    }
}
