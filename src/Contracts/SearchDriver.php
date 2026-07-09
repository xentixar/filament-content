<?php

namespace Xentixar\FilamentContent\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface SearchDriver
{
    public static function name(): string;

    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder;
}
