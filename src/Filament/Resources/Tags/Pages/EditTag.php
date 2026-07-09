<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconEditFormActions;
use Xentixar\FilamentContent\Filament\Resources\Concerns\RedirectsToResourceIndex;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\Term;

/** @extends EditRecord<Term> */
class EditTag extends EditRecord
{
    use HasIconEditFormActions;
    use RedirectsToResourceIndex;

    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StandardActions::delete(DeleteAction::make()),
        ];
    }
}
