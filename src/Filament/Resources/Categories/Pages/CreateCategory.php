<?php

namespace Xentixar\FilamentContent\Filament\Resources\Categories\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\Categories\CategoryResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\CreatesTerm;

class CreateCategory extends CreateRecord
{
    use CreatesTerm;

    protected static string $resource = CategoryResource::class;
}
