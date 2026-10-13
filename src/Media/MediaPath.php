<?php

namespace Xentixar\FilamentContent\Media;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    /**
     * Build a URL-safe filename from an uploaded file's original name that does not
     * collide with an existing file in the directory.
     */
    public static function slugFilename(string $originalName, ?string $extension, Filesystem $disk, ?string $directory = null): string
    {
        $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: Str::random(40);
        $suffix = filled($extension) ? '.'.strtolower($extension) : '';
        $prefix = filled($directory) ? rtrim($directory, '/').'/' : '';

        $name = $base.$suffix;

        for ($i = 2; $disk->exists($prefix.$name); $i++) {
            $name = "{$base}-{$i}{$suffix}";
        }

        return $name;
    }
}
