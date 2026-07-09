<?php

namespace Xentixar\FilamentContent\Filament\Resources\Tags\Schemas;

use Filament\Schemas\Schema;
use Xentixar\FilamentContent\Taxonomies\Tag;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return app(Tag::class)->form($schema);
    }
}
