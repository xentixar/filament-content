<?php

namespace Xentixar\FilamentContent\Mcp;

use Illuminate\Support\Carbon;

enum TokenExpiration: string
{
    case OneMonth = '1m';
    case ThreeMonths = '3m';
    case TwelveMonths = '12m';
    case Never = 'never';

    public function label(): string
    {
        return match ($this) {
            self::OneMonth => '1 month',
            self::ThreeMonths => '3 months',
            self::TwelveMonths => '12 months',
            self::Never => 'Never',
        };
    }

    public function expiresAt(): ?Carbon
    {
        return match ($this) {
            self::OneMonth => now()->addMonthNoOverflow(),
            self::ThreeMonths => now()->addMonthsNoOverflow(3),
            self::TwelveMonths => now()->addMonthsNoOverflow(12),
            self::Never => null,
        };
    }
}
