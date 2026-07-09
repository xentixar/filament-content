<?php

namespace Xentixar\FilamentContent\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum NewsletterStatus: string implements HasColor, HasIcon, HasLabel
{
    case Subscribed = 'subscribed';
    case Unsubscribed = 'unsubscribed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Subscribed => 'Subscribed',
            self::Unsubscribed => 'Unsubscribed',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Subscribed => 'success',
            self::Unsubscribed => 'gray',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Subscribed => 'heroicon-o-envelope',
            self::Unsubscribed => 'heroicon-o-envelope-open',
        };
    }
}
