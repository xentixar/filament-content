<?php

namespace Xentixar\FilamentContent\Enums;

enum PublicationStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Archived = 'archived';
    case Private = 'private';

    public function label(): string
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

    public function isPubliclyVisible(): bool
    {
        return in_array($this, [self::Published, self::Scheduled], true);
    }
}
