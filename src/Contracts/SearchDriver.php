<?php

namespace Xentixar\FilamentContent\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Xentixar\FilamentContent\Models\ContentEntry;

interface SearchDriver
{
    public static function name(): string;

    /**
     * @return Builder<ContentEntry>
     */
    public function search(string $query, ?string $contentType = null, ?string $locale = null): Builder;
}
