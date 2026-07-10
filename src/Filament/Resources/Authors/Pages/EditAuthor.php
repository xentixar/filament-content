<?php

namespace Xentixar\FilamentContent\Filament\Resources\Authors\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Xentixar\FilamentContent\Filament\Resources\Authors\AuthorResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconEditFormActions;
use Xentixar\FilamentContent\Filament\Resources\Concerns\RedirectsToResourceIndex;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\Author;

/** @extends EditRecord<Author> */
class EditAuthor extends EditRecord
{
    use HasIconEditFormActions;
    use RedirectsToResourceIndex;

    protected static string $resource = AuthorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StandardActions::delete(DeleteAction::make()),
        ];
    }
}
