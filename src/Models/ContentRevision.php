<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentRevision extends Model
{
    protected $table = 'content_revisions';

    protected $fillable = [
        'content_entry_id',
        'user_id',
        'title',
        'slug',
        'status',
        'data',
        'seo',
        'taxonomy_terms',
        'published_at',
        'scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'seo' => 'array',
            'taxonomy_terms' => 'array',
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    public function entry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class, 'content_entry_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model'));
    }
}
