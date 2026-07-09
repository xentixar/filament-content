<?php

if (! function_exists('filament_content')) {
    function filament_content(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return app('filament-content');
        }

        return config("filament-content.{$key}", $default);
    }
}
