<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Xentixar\FilamentContent\Enums\CommentStatus;

class ContentComment extends Model
{
    protected $table = 'content_comments';

    protected $fillable = [
        'content_entry_id',
        'user_id',
        'author_name',
        'author_email',
        'body',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => CommentStatus::class,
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
