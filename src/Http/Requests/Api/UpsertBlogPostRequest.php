<?php

namespace Xentixar\FilamentContent\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Enums\PublicationStatus;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\Author;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;

class UpsertBlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $slugRule = Rule::unique('content_entries', 'slug')
            ->where('content_type', BlogPost::slug());

        $post = $this->writablePost();

        if ($post) {
            $slugRule->ignore($post->id);
        }

        if (FilamentContent::modules()->enabled('localization')) {
            $slugRule->where(
                'locale',
                $this->input('locale', FilamentContent::locale()->default()),
            );
        }

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'data' => ['nullable', 'array'],
            'data.excerpt' => ['nullable', 'string', 'max:500'],
            'data.body' => ['nullable', 'string'],
            'author_id' => ['nullable', 'integer', Rule::exists(Author::class, 'id')],
            'seo' => ['nullable', 'array'],
            'seo.meta_title' => ['nullable', 'string', 'max:255'],
            'seo.meta_description' => ['nullable', 'string', 'max:320'],
            'published_at' => ['nullable', 'date'],
            'scheduled_at' => ['nullable', 'date'],
        ];

        if (FilamentContent::modules()->enabled('password_protection')) {
            $rules['password'] = ['nullable', 'string', 'max:255'];
        }

        if (FilamentContent::modules()->enabled('localization')) {
            $rules['locale'] = [
                'nullable',
                'string',
                Rule::in(array_keys(FilamentContent::locale()->supported())),
            ];
        }

        foreach (FilamentContent::taxonomies()->all() as $taxonomy) {
            $slug = $taxonomy::slug();

            $rules["{$slug}_ids"] = ['nullable', 'array'];
            $rules["{$slug}_ids.*"] = [
                'integer',
                Rule::exists(Term::class, 'id')->where('taxonomy', $slug),
            ];
        }

        return $rules;
    }

    protected function writablePost(): ?ContentEntry
    {
        $slug = $this->route('slug');

        if (! is_string($slug)) {
            return null;
        }

        return ContentEntry::query()
            ->ofType(BlogPost::slug())
            ->when(
                FilamentContent::modules()->enabled('localization'),
                fn ($query) => $query->forLocale(
                    FilamentContent::locale()->resolve($this->query('locale')),
                ),
            )
            ->where('slug', $slug)
            ->first();
    }
}
