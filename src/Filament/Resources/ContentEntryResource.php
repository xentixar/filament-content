<?php

namespace Xentixar\FilamentContent\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Xentixar\FilamentContent\Contracts\ContentType;
use Xentixar\FilamentContent\Models\ContentEntry;

abstract class ContentEntryResource extends Resource
{
    protected static ?string $model = ContentEntry::class;

    protected static ?string $recordTitleAttribute = 'title';

    /** @var class-string<ContentType> */
    protected static string $contentType;

    public static function getContentTypeSlug(): string
    {
        return static::$contentType::slug();
    }

    public static function getContentType(): ContentType
    {
        return app(static::$contentType);
    }

    public static function getModelLabel(): string
    {
        return static::$contentType::label();
    }

    public static function getPluralModelLabel(): string
    {
        return static::$contentType::pluralLabel();
    }

    public static function getNavigationIcon(): string|\BackedEnum|\Illuminate\Contracts\Support\Htmlable|null
    {
        return static::$contentType::navigationIcon();
    }

    public static function getNavigationGroup(): ?string
    {
        return static::$contentType::navigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return static::$contentType::navigationSort();
    }

    public static function form(Schema $schema): Schema
    {
        return static::getContentType()->form($schema);
    }

    public static function table(Table $table): Table
    {
        return static::getContentType()->table($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->ofType(static::$contentType::slug());
    }
}
