<?php

namespace Xentixar\FilamentContent\Filament\Resources\Categories\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Xentixar\FilamentContent\Filament\Resources\Categories\CategoryResource;
use Xentixar\FilamentContent\Filament\StandardActions;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StandardActions::create(CreateAction::make()),
        ];
    }
}
