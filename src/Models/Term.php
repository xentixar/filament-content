<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

/**
 * @property int $id
 * @property string $taxonomy
 * @property string $slug
 * @property string $name
 * @property string|null $description
 * @property int|null $parent_id
 * @property array<string, mixed>|null $meta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Term|null $parent
 * @property-read Collection<int, Term> $children
 * @property-read Collection<int, ContentEntry> $entries
 *
 * @method static Builder<static> query()
 * @method static Builder<static> forTaxonomy(string $taxonomy)
 */
class Term extends Model
{
    protected $table = 'content_terms';

    protected $fillable = [
        'taxonomy',
        'slug',
        'name',
        'description',
        'parent_id',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    /** @return BelongsTo<Term, $this> */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** @return HasMany<Term, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** @return BelongsToMany<ContentEntry, $this> */
    public function entries(): BelongsToMany
    {
        return $this->belongsToMany(ContentEntry::class, 'content_entry_term');
    }

    /**
     * @param  Builder<Term>  $query
     * @return Builder<Term>
     */
    protected function scopeForTaxonomy(Builder $query, string $taxonomy): Builder
    {
        return $query->where('taxonomy', $taxonomy);
    }

    public function url(): ?string
    {
        $route = "filament-content.taxonomy.{$this->taxonomy}";

        if (! Route::has($route)) {
            return null;
        }

        return route($route, $this->slug);
    }
}
