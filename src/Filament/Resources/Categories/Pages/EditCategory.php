<?php

namespace Xentixar\FilamentContent\Filament\Resources\Categories\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Xentixar\FilamentContent\Filament\Resources\Categories\CategoryResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconEditFormActions;
use Xentixar\FilamentContent\Filament\Resources\Concerns\RedirectsToResourceIndex;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\Term;

/** @extends EditRecord<Term> */
class EditCategory extends EditRecord
{
    use HasIconEditFormActions;
    use RedirectsToResourceIndex;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StandardActions::delete(DeleteAction::make()),
        ];
    }
}
