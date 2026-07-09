<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\Concerns\CreatesTerm;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconFormActions;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;

class CreateTag extends CreateRecord
{
    use CreatesTerm;
    use HasIconFormActions;

    protected static string $resource = TagResource::class;
}
