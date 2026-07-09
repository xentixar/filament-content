<?php

namespace Xentixar\FilamentContent\Filament\Resources\Base;

use Filament\Resources\Resource;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Xentixar\FilamentContent\Contracts\Taxonomy;
use Xentixar\FilamentContent\Filament\Resources\Concerns\UsesAdminPanelNavigation;
use Xentixar\FilamentContent\Models\Term;

abstract class TermResource extends Resource
{
    use UsesAdminPanelNavigation;

    protected static ?string $model = Term::class;

    protected static ?string $recordTitleAttribute = 'name';

    /** @var class-string<Taxonomy> */
    protected static string $taxonomy;

    public static function getTaxonomySlug(): string
    {
        return static::$taxonomy::slug();
    }

    public static function getTaxonomy(): Taxonomy
    {
        return app(static::$taxonomy);
    }

    public static function getModelLabel(): string
    {
        return static::$taxonomy::label();
    }

    public static function getPluralModelLabel(): string
    {
        return static::$taxonomy::pluralLabel();
    }

    public static function getNavigationIcon(): string|\BackedEnum|Htmlable|null
    {
        return static::$taxonomy::navigationIcon();
    }

    public static function getNavigationSort(): ?int
    {
        return static::$taxonomy::navigationSort();
    }

    /** @return Builder<Term> */
    public static function getEloquentQuery(): Builder
    {
        /** @var Builder<Term> $query */
        $query = parent::getEloquentQuery();

        return $query->forTaxonomy(static::$taxonomy::slug());
    }
}
