<?php

namespace Xentixar\FilamentContent\Taxonomies;

use Xentixar\FilamentContent\Filament\Resources\Categories\CategoryResource;

class Category extends BaseTaxonomy
{
    public static function slug(): string
    {
        return 'category';
    }

    public static function label(): string
    {
        return 'Category';
    }

    public static function hierarchical(): bool
    {
        return true;
    }

    public static function resource(): string
    {
        return CategoryResource::class;
    }

    public static function navigationIcon(): string
    {
        return 'heroicon-o-folder';
    }

    public static function navigationSort(): ?int
    {
        return 2;
    }
}
