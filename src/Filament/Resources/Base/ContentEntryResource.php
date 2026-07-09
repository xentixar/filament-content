<?php

namespace Xentixar\FilamentContent\Filament\Resources\Base;

use Filament\Resources\Resource;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Xentixar\FilamentContent\Contracts\ContentType;
use Xentixar\FilamentContent\Filament\Resources\Concerns\UsesAdminPanelNavigation;
use Xentixar\FilamentContent\Models\ContentEntry;

abstract class ContentEntryResource extends Resource
{
    use UsesAdminPanelNavigation;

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

    public static function getNavigationIcon(): string|\BackedEnum|Htmlable|null
    {
        return static::$contentType::navigationIcon();
    }

    public static function getNavigationSort(): ?int
    {
        return static::$contentType::navigationSort();
    }

    /** @return Builder<ContentEntry> */
    public static function getEloquentQuery(): Builder
    {
        /** @var Builder<ContentEntry> $query */
        $query = parent::getEloquentQuery();

        return $query->ofType(static::$contentType::slug());
    }
}
