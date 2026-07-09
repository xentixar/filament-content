<?php

namespace Xentixar\FilamentContent\Contracts;

use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;

interface ContentType
{
    public static function slug(): string;

    public static function label(): string;

    public static function pluralLabel(): string;

    /** @return class-string */
    public static function resource(): string;

    public static function navigationIcon(): string|BackedEnum|Htmlable|null;

    public static function navigationGroup(): ?string;

    public static function navigationSort(): ?int;

    public function form(Schema $schema): Schema;

    public function table(Table $table): Table;
}
