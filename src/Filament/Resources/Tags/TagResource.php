<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags;

use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Xentixar\FilamentContent\Filament\Resources\Base\TermResource;
use Xentixar\FilamentContent\Filament\Resources\Tags\Pages\CreateTag;
use Xentixar\FilamentContent\Filament\Resources\Tags\Pages\EditTag;
use Xentixar\FilamentContent\Filament\Resources\Tags\Pages\ListTags;
use Xentixar\FilamentContent\Filament\Resources\Tags\Schemas\TagForm;
use Xentixar\FilamentContent\Filament\Resources\Tags\Tables\TagsTable;
use Xentixar\FilamentContent\Taxonomies\Tag;

class TagResource extends TermResource
{
    protected static string $taxonomy = Tag::class;

    public static function form(Schema $schema): Schema
    {
        return TagForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TagsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTags::route('/'),
            'create' => CreateTag::route('/create'),
            'edit' => EditTag::route('/{record}/edit'),
        ];
    }
}
