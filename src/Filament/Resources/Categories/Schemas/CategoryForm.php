<?php

namespace Xentixar\FilamentContent\Filament\Resources\Categories\Schemas;

use Filament\Schemas\Schema;
use Xentixar\FilamentContent\Taxonomies\Category;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return app(Category::class)->form($schema);
    }
}
