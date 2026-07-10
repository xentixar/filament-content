<?php

namespace Xentixar\FilamentContent\Filament\Resources\Authors\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\Authors\AuthorResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconCreateFormActions;
use Xentixar\FilamentContent\Filament\Resources\Concerns\RedirectsToResourceIndex;
use Xentixar\FilamentContent\Models\Author;

/** @extends CreateRecord<Author> */
class CreateAuthor extends CreateRecord
{
    use HasIconCreateFormActions;
    use RedirectsToResourceIndex;

    protected static string $resource = AuthorResource::class;
}
