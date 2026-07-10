<?php

namespace Xentixar\FilamentContent\Filament\Resources\Authors\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Xentixar\FilamentContent\Filament\Resources\Authors\AuthorResource;
use Xentixar\FilamentContent\Filament\StandardActions;

class ListAuthors extends ListRecords
{
    protected static string $resource = AuthorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StandardActions::create(CreateAction::make()),
        ];
    }
}
