<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $content_entry_id
 * @property Carbon $viewed_at
 * @property-read ContentEntry $entry
 */
class ContentEntryView extends Model
{
    public $timestamps = false;

    protected $table = 'content_entry_views';

    protected $fillable = [
        'content_entry_id',
        'viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<ContentEntry, $this> */
    public function entry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class, 'content_entry_id');
    }

    public static function record(ContentEntry $entry): void
    {
        static::query()->create([
            'content_entry_id' => $entry->getKey(),
            'viewed_at' => now(),
        ]);
    }
}
