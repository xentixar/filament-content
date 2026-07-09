<?php

namespace Xentixar\FilamentContent\Contracts;

interface Taxonomy
{
    public static function slug(): string;

    public static function label(): string;

    public static function pluralLabel(): string;

    public static function hierarchical(): bool;
}
