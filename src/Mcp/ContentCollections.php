<?php

namespace Xentixar\FilamentContent\Mcp;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\Author;
use Xentixar\FilamentContent\Models\ContentComment;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\NewsletterSubscriber;
use Xentixar\FilamentContent\Models\Term;

class ContentCollections
{
    /** @return array<string, string> */
    public function labels(): array
    {
        $labels = ['authors' => 'Authors'];

        foreach (FilamentContent::contentTypes()->all() as $slug => $type) {
            $labels["entries:{$slug}"] = $type::pluralLabel();
        }

        foreach (FilamentContent::taxonomies()->all() as $slug => $taxonomy) {
            $labels["terms:{$slug}"] = $taxonomy::pluralLabel();
        }

        if (FilamentContent::modules()->enabled('comments')) {
            $labels['comments'] = 'Comments';
        }

        if (FilamentContent::modules()->enabled('newsletter')) {
            $labels['newsletter'] = 'Newsletter subscribers';
        }

        return $labels;
    }

    public function allows(Request $request, string $collection, bool $write = false): bool
    {
        $user = $request->user();

        return $user !== null
            && TokenManager::allowsWriteMode($user, $write)
            && Gate::forUser($user)->allows('filament-content.mcp.read', $collection)
            && (! $write || (
                config('filament-content.mcp.write', false)
                && Gate::forUser($user)->allows('filament-content.mcp.write', $collection)
            ));
    }

    public function authorize(Request $request, string $collection, bool $write = false): void
    {
        if (! $this->allows($request, $collection, $write)) {
            throw new AuthorizationException('You do not have access to this content collection or operation.');
        }
    }

    /** @return Builder<Author>|Builder<ContentEntry>|Builder<Term>|Builder<ContentComment>|Builder<NewsletterSubscriber> */
    public function query(string $collection): Builder
    {
        [$kind, $type] = array_pad(explode(':', $collection, 2), 2, '');

        return match ($kind) {
            'authors' => Author::query(),
            'entries' => ContentEntry::query()->ofType($type),
            'terms' => Term::query()->forTaxonomy($type),
            'comments' => ContentComment::query(),
            'newsletter' => NewsletterSubscriber::query(),
            default => throw ValidationException::withMessages(['collection' => 'Unknown content collection.']),
        };
    }

    /** @return array<string, mixed> */
    public function record(Author|ContentEntry|Term|ContentComment|NewsletterSubscriber $record, bool $summary = false): array
    {
        $fields = match (true) {
            $record instanceof ContentEntry => [
                'id', 'title', 'slug', 'content_type', 'status', 'locale', 'author_id',
                'published_at', 'scheduled_at', 'updated_at',
            ],
            $record instanceof Term => ['id', 'taxonomy', 'name', 'slug', 'parent_id', 'updated_at'],
            $record instanceof ContentComment => ['id', 'content_entry_id', 'author_name', 'status', 'created_at'],
            $record instanceof NewsletterSubscriber => ['id', 'email', 'status', 'subscribed_at', 'unsubscribed_at'],
            default => ['id', 'name', 'updated_at'],
        };

        if ($summary) {
            return $record->only($fields);
        }

        if ($record instanceof ContentEntry) {
            return [
                ...$record->only([...$fields, 'parent_id']),
                'excerpt' => $record->excerpt(),
                'featured_image_url' => FilamentContent::modules()->enabled('media') ? $record->featuredImageUrl() : null,
                'body_html' => $record->body(),
                'blocks' => $record->blocks(),
                'seo' => $record->only(['seo'])['seo'],
                'password_protected' => $record->isPasswordProtected(),
                'term_ids' => (object) $record->taxonomySnapshot(),
            ];
        }

        $details = match (true) {
            $record instanceof Term => ['description'],
            $record instanceof Author => ['bio'],
            $record instanceof ContentComment => ['body'],
            default => [],
        };

        return $record->only([...$fields, ...$details]);
    }
}
