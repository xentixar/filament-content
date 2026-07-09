<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Xentixar\FilamentContent\Enums\CommentStatus;

/**
 * @property int $id
 * @property int $content_entry_id
 * @property int|null $user_id
 * @property string $author_name
 * @property string|null $author_email
 * @property string $body
 * @property CommentStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read ContentEntry $entry
 * @property-read Model|null $user
 */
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

    /** @return BelongsTo<ContentEntry, $this> */
    public function entry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class, 'content_entry_id');
    }

    /** @return BelongsTo<Model, $this> */
    public function user(): BelongsTo
    {
        /** @var class-string<Model> $model */
        $model = config('auth.providers.users.model');

        return $this->belongsTo($model, 'user_id');
    }
}
