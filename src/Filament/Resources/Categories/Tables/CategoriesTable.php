<?php

namespace Xentixar\FilamentContent\Filament\Resources\Categories\Tables;

use Filament\Tables\Table;
use Xentixar\FilamentContent\Taxonomies\Category;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return app(Category::class)->table($table);
    }
}
