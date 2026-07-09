<?php

namespace Xentixar\FilamentContent\Filament\Resources;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

abstract class ListContentEntries extends ListRecords
{
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
