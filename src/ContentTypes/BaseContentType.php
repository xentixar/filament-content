<?php

namespace Xentixar\FilamentContent\ContentTypes;

use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Xentixar\FilamentContent\Contracts\ContentType;

abstract class BaseContentType implements ContentType
{
    public static function pluralLabel(): string
    {
        return static::label().'s';
    }

    abstract public function form(Schema $schema): Schema;

    abstract public function table(Table $table): Table;
}
