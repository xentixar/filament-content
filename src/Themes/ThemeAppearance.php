<?php

namespace Xentixar\FilamentContent\Themes;

class ThemeAppearance
{
    public const SESSION_KEY = 'filament-content.appearance';

    public const COOKIE_KEY = 'filament_content_appearance';

    /** @var list<string> */
    public const PREFERENCES = ['light', 'dark', 'system'];

    public function preference(): string
    {
        $preference = session(self::SESSION_KEY)
            ?? request()->cookie(self::COOKIE_KEY)
            ?? config('filament-content.appearance.default', 'system');

        return in_array($preference, self::PREFERENCES, true) ? $preference : 'system';
    }

    public function resolved(): string
    {
        return match ($this->preference()) {
            'dark' => 'dark',
            'light' => 'light',
            default => 'light',
        };
    }

    public function set(string $preference): void
    {
        if (! in_array($preference, self::PREFERENCES, true)) {
            return;
        }

        session([self::SESSION_KEY => $preference]);

        cookie()->queue(cookie(
            self::COOKIE_KEY,
            $preference,
            minutes: 60 * 24 * 365,
        ));
    }
}
