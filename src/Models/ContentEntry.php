<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Xentixar\FilamentContent\Enums\PublicationStatus;

class ContentEntry extends Model
{
    use SoftDeletes;

    protected $table = 'content_entries';

    protected $fillable = [
        'content_type',
        'slug',
        'title',
        'status',
        'data',
        'seo',
        'author_id',
        'parent_id',
        'locale',
        'password',
        'published_at',
        'scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => PublicationStatus::class,
            'data' => 'array',
            'seo' => 'array',
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model'));
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(Term::class, 'content_entry_term');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ContentRevision::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', PublicationStatus::Published)
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeOfType(Builder $query, string $contentType): Builder
    {
        return $query->where('content_type', $contentType);
    }

    public function scopeForTerm(Builder $query, Term $term): Builder
    {
        return $query->whereHas('terms', fn (Builder $query) => $query->whereKey($term->getKey()));
    }

    public function isPasswordProtected(): bool
    {
        return filled($this->password);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function url(): string
    {
        return route('filament-content.blog.show', $this->slug);
    }

    public function excerpt(): ?string
    {
        return $this->data['excerpt'] ?? null;
    }

    public function body(): ?string
    {
        return $this->data['body'] ?? null;
    }

    public function metaTitle(): string
    {
        return $this->seo['meta_title'] ?? $this->title;
    }

    public function metaDescription(): ?string
    {
        return $this->seo['meta_description'] ?? $this->excerpt();
    }

    /** @return array<string, mixed> */
    public function structuredData(): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->metaTitle(),
            'url' => $this->url(),
            'mainEntityOfPage' => $this->url(),
            'dateModified' => $this->updated_at?->toIso8601String(),
        ];

        if ($description = $this->metaDescription()) {
            $data['description'] = $description;
        }

        if ($this->published_at) {
            $data['datePublished'] = $this->published_at->toIso8601String();
        }

        if ($this->author) {
            $data['author'] = [
                '@type' => 'Person',
                'name' => $this->author->name,
            ];
        }

        return array_filter($data, fn (mixed $value): bool => $value !== null);
    }

    /** @return array<int> */
    public function termIdsForTaxonomy(string $taxonomy): array
    {
        return $this->terms()
            ->where('taxonomy', $taxonomy)
            ->pluck('content_terms.id')
            ->all();
    }

    /** @param  array<int>  $termIds */
    public function syncTaxonomyTerms(string $taxonomy, array $termIds): void
    {
        $keep = $this->terms()
            ->where('taxonomy', '!=', $taxonomy)
            ->pluck('content_terms.id');

        $this->terms()->sync($keep->merge($termIds)->unique()->values()->all());
    }
}
