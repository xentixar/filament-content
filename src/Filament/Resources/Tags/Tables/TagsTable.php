<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Tables;

use Filament\Tables\Table;
use Xentixar\FilamentContent\Taxonomies\Tag;

class TagsTable
{
    public static function configure(Table $table): Table
    {
        return app(Tag::class)->table($table);
    }
}
