<?php

namespace Xentixar\FilamentContent\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\Author;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;

/** @mixin ContentEntry */
class ContentEntryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content_type' => $this->content_type,
            'slug' => $this->slug,
            'locale' => $this->when(
                FilamentContent::modules()->enabled('localization'),
                $this->locale ?? FilamentContent::locale()->default(),
            ),
            'title' => $this->title,
            'password_protected' => $this->isPasswordProtected(),
            'excerpt' => $this->when(! $this->isPasswordProtected(), $this->excerpt()),
            'body' => $this->when(
                $request->routeIs(
                    'filament-content.api.posts.show',
                    'filament-content.api.posts.store',
                    'filament-content.api.posts.update',
                ) && ! $this->isPasswordProtected(),
                $this->body(),
            ),
            'seo' => $this->seo,
            'published_at' => $this->published_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'url' => $this->url(),
            'author_name' => $this->authorName(),
            'author' => $this->whenLoaded('author', function (): ?array {
                $author = $this->author;

                if (! $author instanceof Author) {
                    return null;
                }

                return [
                    'id' => $author->getKey(),
                    'name' => $author->name,
                    'bio' => $author->bio,
                ];
            }),
            'terms' => $this->whenLoaded('terms', function (): Collection {
                return $this->terms->map(fn (Term $term): array => [
                    'taxonomy' => $term->taxonomy,
                    'slug' => $term->slug,
                    'name' => $term->name,
                ])->values();
            }),
        ];
    }
}
