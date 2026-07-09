<?php

namespace Xentixar\FilamentContent\Models;

use Laravel\Scout\Searchable;
use Xentixar\FilamentContent\Enums\PublicationStatus;

class ScoutContentEntry extends ContentEntry
{
    use Searchable;

    /** @return array<string, mixed> */
    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'content_type' => $this->content_type,
            'locale' => $this->locale,
            'excerpt' => $this->excerpt(),
            'body' => $this->body(),
        ];
    }

    public function shouldBeSearchable(): bool
    {
        if ($this->trashed() || $this->isPasswordProtected()) {
            return false;
        }

        if ($this->status !== PublicationStatus::Published) {
            return false;
        }

        return $this->published_at === null || $this->published_at <= now();
    }

    public function searchableAs(): string
    {
        return 'content_entries';
    }
}
