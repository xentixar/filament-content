<?php

namespace Xentixar\FilamentContent\Media;

use Illuminate\Support\Facades\Storage;

class MediaPath
{
    public static function url(mixed $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (is_array($path)) {
            $firstKey = array_key_first($path);

            if (! is_int($firstKey) && ! is_string($firstKey)) {
                return null;
            }

            $path = $path[$firstKey] ?? null;
        }

        if (! is_string($path) || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        $url = Storage::disk(config('filament-content.media.disk', 'public'))->url($path);

        if (str_starts_with($url, '/')) {
            return url($url);
        }

        return $url;
    }

    public static function disk(): string
    {
        return (string) config('filament-content.media.disk', 'public');
    }

    public static function directory(): string
    {
        return (string) config('filament-content.media.directory', 'content');
    }
}
