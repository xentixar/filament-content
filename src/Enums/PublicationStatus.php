<?php

namespace Xentixar\FilamentContent\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum PublicationStatus: string implements HasColor, HasIcon, HasLabel
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Archived = 'archived';
    case Private = 'private';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::PendingReview => 'Pending Review',
            self::Scheduled => 'Scheduled',
            self::Published => 'Published',
            self::Archived => 'Archived',
            self::Private => 'Private',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'primary',
            self::PendingReview => 'warning',
            self::Scheduled => 'info',
            self::Published => 'success',
            self::Archived => 'warning',
            self::Private => 'danger',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Draft => 'heroicon-o-document-text',
            self::PendingReview => 'heroicon-o-clock',
            self::Scheduled => 'heroicon-o-calendar',
            self::Published => 'heroicon-o-check-circle',
            self::Archived => 'heroicon-o-archive-box',
            self::Private => 'heroicon-o-lock',
        };
    }

    public function isPubliclyVisible(): bool
    {
        return in_array($this, [self::Published, self::Scheduled], true);
    }
}
