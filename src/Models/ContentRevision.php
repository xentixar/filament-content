<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $content_entry_id
 * @property int|null $user_id
 * @property string $title
 * @property string|null $slug
 * @property string $status
 * @property array<string, mixed>|null $data
 * @property array<string, mixed>|null $seo
 * @property array<string, array<int>>|null $taxonomy_terms
 * @property Carbon|null $published_at
 * @property Carbon|null $scheduled_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read ContentEntry $entry
 * @property-read Model|null $user
 */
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
