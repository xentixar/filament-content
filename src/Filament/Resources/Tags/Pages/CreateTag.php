<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\Concerns\CreatesTerm;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconCreateFormActions;
use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;
use Xentixar\FilamentContent\Models\Term;

/** @extends CreateRecord<Term> */
class CreateTag extends CreateRecord
{
    use CreatesTerm;
    use HasIconCreateFormActions;

    protected static string $resource = TagResource::class;
}
