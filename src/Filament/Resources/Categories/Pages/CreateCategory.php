<?php

namespace Xentixar\FilamentContent\Filament\Resources\Categories\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\Categories\CategoryResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\CreatesTerm;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconCreateFormActions;
use Xentixar\FilamentContent\Models\Term;

/** @extends CreateRecord<Term> */
class CreateCategory extends CreateRecord
{
    use CreatesTerm;
    use HasIconCreateFormActions;

    protected static string $resource = CategoryResource::class;
}
