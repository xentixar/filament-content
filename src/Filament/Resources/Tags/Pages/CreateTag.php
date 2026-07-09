<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\Concerns\CreatesTerm;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;

class CreateTag extends CreateRecord
{
    use CreatesTerm;

    protected static string $resource = TagResource::class;
}
