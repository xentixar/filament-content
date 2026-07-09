<?php

namespace Xentixar\FilamentContent\Localization;

class LocaleManager
{
    public function enabled(): bool
    {
        return (bool) config('filament-content.modules.localization', false);
    }

    public function default(): string
    {
        return (string) (config('filament-content.localization.default') ?: config('app.locale', 'en'));
    }

    public function current(): string
    {
        if (! $this->enabled()) {
            return $this->default();
        }

        $locale = app()->getLocale();

        return array_key_exists($locale, $this->supported()) ? $locale : $this->default();
    }

    /** @return array<string, string> */
    public function supported(): array
    {
        return config('filament-content.localization.locales', []);
    }

    public function resolve(?string $locale = null): string
    {
        if (! $this->enabled()) {
            return $this->default();
        }

        $locale ??= app()->getLocale();

        return array_key_exists($locale, $this->supported()) ? $locale : $this->default();
    }
}
