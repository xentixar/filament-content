<?php

namespace Xentixar\FilamentContent\Taxonomies;

use Xentixar\FilamentContent\Filament\Resources\Tags\TagResource;

class Tag extends BaseTaxonomy
{
    public static function slug(): string
    {
        return 'tag';
    }

    public static function label(): string
    {
        return 'Tag';
    }

    public static function resource(): string
    {
        return TagResource::class;
    }

    public static function navigationIcon(): string
    {
        return 'heroicon-o-tag';
    }

    public static function navigationSort(): ?int
    {
        return 3;
    }
}
