<?php

namespace Xentixar\FilamentContent\Filament\Resources\Categories;

use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Xentixar\FilamentContent\Filament\Resources\Base\TermResource;
use Xentixar\FilamentContent\Filament\Resources\Categories\Pages\CreateCategory;
use Xentixar\FilamentContent\Filament\Resources\Categories\Pages\EditCategory;
use Xentixar\FilamentContent\Filament\Resources\Categories\Pages\ListCategories;
use Xentixar\FilamentContent\Filament\Resources\Categories\Schemas\CategoryForm;
use Xentixar\FilamentContent\Filament\Resources\Categories\Tables\CategoriesTable;
use Xentixar\FilamentContent\Taxonomies\Category;

class CategoryResource extends TermResource
{
    protected static string $taxonomy = Category::class;

    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
