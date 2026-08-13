<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\Editor\ImageCaption;
use Xentixar\FilamentContent\Enums\CommentStatus;
use Xentixar\FilamentContent\Enums\PublicationStatus;
use Xentixar\FilamentContent\Localization\LocaleManager;
use Xentixar\FilamentContent\Media\MediaPath;
use Xentixar\FilamentContent\Modules\ModuleManager;
use Xentixar\FilamentContent\Support\TableOfContents;
use Xentixar\FilamentContent\Taxonomies\TaxonomyRegistry;

/**
 * @property int $id
 * @property string $content_type
 * @property string $slug
 * @property string $title
 * @property PublicationStatus $status
 * @property array<string, mixed>|null $data
 * @property array<string, mixed>|null $seo
 * @property int|null $author_id
 * @property int|null $parent_id
 * @property string|null $locale
 * @property string|null $password
 * @property Carbon|null $published_at
 * @property Carbon|null $scheduled_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read int|null $views_count
 * @property-read Author|null $author
 * @property-read ContentEntry|null $parent
 * @property-read Collection<int, ContentEntry> $children
 * @property-read Collection<int, Term> $terms
 * @property-read Collection<int, ContentRevision> $revisions
 * @property-read Collection<int, ContentComment> $comments
 * @property-read Collection<int, ContentEntryView> $views
 *
 * @method static Builder<static> query()
 * @method static Builder<static> published()
 * @method static Builder<static> ofType(string $contentType)
 * @method static Builder<static> forTerm(Term $term)
 * @method static Builder<static> forLocale(?string $locale = null)
 */
class ContentEntry extends Model
{
    use SoftDeletes;

    protected $table = 'content_entries';

    /** @var list<string> */
    protected $hidden = [
        'password',
    ];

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

    /** @return BelongsTo<Author, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class, 'author_id');
    }

    /** @return BelongsTo<ContentEntry, $this> */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** @return HasMany<ContentEntry, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** @return BelongsToMany<Term, $this> */
    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(Term::class, 'content_entry_term');
    }

    /** @return HasMany<ContentRevision, $this> */
    public function revisions(): HasMany
    {
        return $this->hasMany(ContentRevision::class);
    }

    /** @return HasMany<ContentComment, $this> */
    public function comments(): HasMany
    {
        return $this->hasMany(ContentComment::class);
    }

    /** @return HasMany<ContentComment, $this> */
    public function approvedComments(): HasMany
    {
        return $this->comments()
            ->where('status', CommentStatus::Approved)
            ->latest();
    }

    /** @return HasMany<ContentEntryView, $this> */
    public function views(): HasMany
    {
        return $this->hasMany(ContentEntryView::class);
    }

    public function viewCount(): int
    {
        if ($this->relationLoaded('views_count')) {
            return (int) $this->views_count;
        }

        return $this->views()->count();
    }

    public function recordView(): void
    {
        ContentEntryView::record($this);
    }

    /**
     * @param  Builder<ContentEntry>  $query
     * @return Builder<ContentEntry>
     */
    protected function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', PublicationStatus::Published)
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * @param  Builder<ContentEntry>  $query
     * @return Builder<ContentEntry>
     */
    protected function scopeOfType(Builder $query, string $contentType): Builder
    {
        return $query->where('content_type', $contentType);
    }

    /**
     * @param  Builder<ContentEntry>  $query
     * @return Builder<ContentEntry>
     */
    protected function scopeForTerm(Builder $query, Term $term): Builder
    {
        return $query->whereHas('terms', fn (Builder $query) => $query->whereKey($term->getKey()));
    }

    /**
     * @param  Builder<ContentEntry>  $query
     * @return Builder<ContentEntry>
     */
    protected function scopeForLocale(Builder $query, ?string $locale = null): Builder
    {
        $manager = app(LocaleManager::class);

        if (! $manager->enabled()) {
            return $query;
        }

        $locale = $locale === null ? $manager->current() : $manager->resolve($locale);

        return $query->where(function (Builder $query) use ($locale, $manager): void {
            $query->where('locale', $locale);

            if ($locale === $manager->default()) {
                $query->orWhereNull('locale');
            }
        });
    }

    public function isPasswordProtected(): bool
    {
        if (! app(ModuleManager::class)->enabled('password_protection')) {
            return false;
        }

        return filled($this->password);
    }

    public function hasPasswordAccess(): bool
    {
        if (! $this->isPasswordProtected()) {
            return true;
        }

        return (bool) session($this->passwordSessionKey());
    }

    public function passwordSessionKey(): string
    {
        return "filament-content.password.{$this->getKey()}";
    }

    public function grantPasswordAccess(): void
    {
        session([$this->passwordSessionKey() => true]);
    }

    public function checkPassword(string $password): bool
    {
        return $this->isPasswordProtected() && is_string($this->password) && Hash::check($password, $this->password);
    }

    public function setPasswordAttribute(?string $value): void
    {
        if ($value === null) {
            $this->attributes['password'] = null;

            return;
        }

        if ($value === '') {
            return;
        }

        $this->attributes['password'] = Hash::make($value);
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

    public function authorName(): ?string
    {
        $name = trim((string) ($this->author->name ?? ''));

        return $name !== '' ? $name : null;
    }

    public function authorBio(): ?string
    {
        $bio = trim((string) ($this->author->bio ?? ''));

        return $bio !== '' ? $bio : null;
    }

    public function authorInitials(): ?string
    {
        return $this->author?->initials();
    }

    public function featuredImageUrl(): ?string
    {
        return MediaPath::url($this->data['featured_image'] ?? null);
    }

    /** @return array<int, array<string, mixed>> */
    public function blocks(): array
    {
        return $this->data['blocks'] ?? [];
    }

    public function body(): ?string
    {
        if ($this->blocks() !== []) {
            $html = app(BlockRegistry::class)->render($this->blocks());

            return $html !== '' ? $html : null;
        }

        $body = $this->data['body'] ?? null;

        if ($body === null || $body === '') {
            return $body;
        }

        return ImageCaption::enrichHtml($body);
    }

    /** @return list<array{id: string, text: string, level: int}> */
    public function tableOfContents(): array
    {
        return $this->resolveTableOfContents()['items'];
    }

    public function bodyWithHeadingIds(): ?string
    {
        $body = $this->resolveTableOfContents()['body'];

        return $body !== '' ? $body : null;
    }

    /** @var array{body: string, items: list<array{id: string, text: string, level: int}>}|null */
    protected ?array $tableOfContentsCache = null;

    /** @return array{body: string, items: list<array{id: string, text: string, level: int}>} */
    protected function resolveTableOfContents(): array
    {
        if ($this->tableOfContentsCache !== null) {
            return $this->tableOfContentsCache;
        }

        $body = $this->body();

        if ($body === null || $body === '') {
            return $this->tableOfContentsCache = ['body' => '', 'items' => []];
        }

        if (! config('filament-content.frontend.toc.enabled', true)) {
            return $this->tableOfContentsCache = ['body' => $body, 'items' => []];
        }

        return $this->tableOfContentsCache = app(TableOfContents::class)->process(
            $body,
            config('filament-content.frontend.toc.levels', ['h2', 'h3', 'h4']),
            (int) config('filament-content.frontend.toc.min_headings', 2),
        );
    }

    public function plainTextBody(): string
    {
        $html = $this->body() ?? '';

        return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public function readingTime(): int
    {
        $text = $this->plainTextBody() ?: ($this->excerpt() ?? '');

        return max(1, (int) ceil(str_word_count($text) / 200));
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

        if ($authorName = $this->authorName()) {
            $data['author'] = [
                '@type' => 'Person',
                'name' => $authorName,
            ];
        }

        if ($image = $this->featuredImageUrl()) {
            $data['image'] = $image;
        }

        return array_filter($data, fn (mixed $value): bool => $value !== null);
    }

    /** @return array<int> */
    public function termIdsForTaxonomy(string $taxonomy): array
    {
        return $this->terms()
            ->where('taxonomy', $taxonomy)
            ->pluck('id')
            ->all();
    }

    /** @param  array<int>  $termIds */
    public function syncTaxonomyTerms(string $taxonomy, array $termIds): void
    {
        $keep = $this->terms()
            ->where('taxonomy', '!=', $taxonomy)
            ->pluck('id');

        $this->terms()->sync($keep->merge($termIds)->unique()->values()->all());
    }

    public function storeRevision(): ?ContentRevision
    {
        if (! config('filament-content.revisions.enabled', true)) {
            return null;
        }

        $revision = $this->revisions()->create([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'slug' => $this->slug,
            'status' => $this->status->value,
            'data' => $this->data,
            'seo' => $this->seo,
            'taxonomy_terms' => $this->taxonomySnapshot(),
            'published_at' => $this->published_at,
            'scheduled_at' => $this->scheduled_at,
        ]);

        $this->pruneRevisions();

        return $revision;
    }

    public function restoreFromRevision(ContentRevision $revision): void
    {
        $attributes = [
            'title' => $revision->title,
            'status' => PublicationStatus::from($revision->status),
            'data' => $revision->data,
            'seo' => $revision->seo,
        ];

        if (filled($revision->slug) || $revision->published_at !== null || $revision->scheduled_at !== null) {
            $attributes['slug'] = $revision->slug;
            $attributes['published_at'] = $revision->published_at;
            $attributes['scheduled_at'] = $revision->scheduled_at;
        }

        $this->update($attributes);

        $this->restoreTaxonomySnapshot($revision->taxonomy_terms ?? []);
    }

    /** @return array<string, array<int>> */
    public function taxonomySnapshot(): array
    {
        return $this->terms()
            ->get()
            ->groupBy('taxonomy')
            ->map(fn ($terms) => $terms->pluck('id')->values()->all())
            ->all();
    }

    /** @param  array<string, array<int>>  $snapshot */
    public function restoreTaxonomySnapshot(array $snapshot): void
    {
        foreach (app(TaxonomyRegistry::class)->all() as $taxonomy) {
            $slug = $taxonomy::slug();
            $this->syncTaxonomyTerms($slug, $snapshot[$slug] ?? []);
        }
    }

    public function pruneRevisions(): void
    {
        $limit = (int) config('filament-content.revisions.limit', 50);
        $excess = $this->revisions()->count() - $limit;

        if ($excess <= 0) {
            return;
        }

        $this->revisions()
            ->oldest()
            ->limit($excess)
            ->delete();
    }
}
