<?php

namespace Xentixar\FilamentContent\Contracts;

use Filament\Schemas\Schema;
use Filament\Tables\Table;

interface ContentType
{
    public static function slug(): string;

    public static function label(): string;

    public static function pluralLabel(): string;

    public function form(Schema $schema): Schema;

    public function table(Table $table): Table;
}
