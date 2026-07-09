<?php

namespace Xentixar\FilamentContent\Filament\Resources\Comments\Pages;

use Filament\Resources\Pages\ListRecords;
use Xentixar\FilamentContent\Filament\Resources\Comments\CommentResource;

class ListComments extends ListRecords
{
    protected static string $resource = CommentResource::class;
}
