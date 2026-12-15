<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;
use Xentixar\FilamentContent\Blocks\HeadingBlock;
use Xentixar\FilamentContent\Blocks\ParagraphBlock;
use Xentixar\FilamentContent\Blocks\QuoteBlock;
use Xentixar\FilamentContent\Enums\PublicationStatus;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Mcp\ContentCollections;
use Xentixar\FilamentContent\Models\Author;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;

#[IsDestructive]
#[IsOpenWorld(false)]
class SaveEntry extends ContentTool
{
    protected string $name = 'save_entry';

    protected string $description = 'Create an entry such as a blog post, or update supplied fields by ID. New entries require a title and default to draft. Use a content type from describe_content.';

    public function schema(JsonSchema $schema): array
    {
        $terms = [];

        foreach (FilamentContent::taxonomies()->all()->keys() as $taxonomy) {
            $terms[$taxonomy] = $schema->array()->items($schema->integer()->min(1));
        }

        $fields = [
            'content_type' => $schema->string()->required(),
            'id' => $schema->integer()->min(1)->description('Existing entry ID. Omit to create.'),
            'title' => $schema->string()->max(255),
            'slug' => $schema->string()->max(255)->description('Defaults to a slug based on the title on create.'),
            'status' => $schema->string()->enum(array_column(PublicationStatus::cases(), 'value')),
            'author_id' => $schema->integer()->min(1)->nullable(),
            'excerpt' => $schema->string()->max(500)->nullable(),
            'body_html' => $schema->string()->nullable()->description('Rich text HTML. Existing blocks take precedence and must be explicitly cleared before switching to rich text.'),
            'published_at' => $schema->string()->format('date-time')->nullable(),
            'scheduled_at' => $schema->string()->format('date-time')->nullable(),
            'seo' => $schema->object([
                'meta_title' => $schema->string()->max(255)->nullable(),
                'meta_description' => $schema->string()->max(320)->nullable(),
            ]),
            'term_ids' => $schema->object($terms)->description('Replace links for supplied taxonomies. An empty list clears that taxonomy. Omitted taxonomies keep their links.'),
        ];

        if (FilamentContent::locale()->enabled()) {
            $fields['locale'] = $schema->string()->enum(array_keys(FilamentContent::locale()->supported()));
        }

        if ($this->writableBlocks() !== []) {
            $fields['blocks'] = $schema->array()->description('Replace content blocks. An empty list clears them.')->items($schema->object([
                'type' => $schema->string()->enum($this->writableBlocks())->required(),
                'data' => $schema->object([
                    'content' => $schema->string()->required(),
                    'level' => $schema->string()->enum(['h2', 'h3', 'h4'])->description('Heading blocks only. Defaults to h2.'),
                    'citation' => $schema->string()->description('Quote blocks only.'),
                ])->required(),
            ]));
        }

        return $fields;
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        $selection = $request->validate([
            'content_type' => ['required', 'string', Rule::in(FilamentContent::contentTypes()->all()->keys()->all())],
            'id' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $type = $selection['content_type'];
        $collection = 'entries:'.$type;
        $collections->authorize($request, $collection, write: true);
        $data = $request->validate($this->rules());

        $entry = DB::transaction(function () use ($data, $selection, $type): ContentEntry {
            $entry = isset($selection['id'])
                ? ContentEntry::query()->ofType($type)->lockForUpdate()->find((int) $selection['id'])
                : new ContentEntry(['content_type' => $type, 'status' => PublicationStatus::Draft]);

            if ($entry === null) {
                throw ValidationException::withMessages(['id' => 'Entry not found for this content type.']);
            }

            $attributes = Arr::only($data, ['title', 'slug', 'status', 'author_id', 'locale', 'published_at', 'scheduled_at']);

            if (! $entry->exists) {
                $attributes['slug'] ??= Str::slug($data['title']);

                if (FilamentContent::locale()->enabled()) {
                    $attributes['locale'] ??= FilamentContent::locale()->default();
                }
            }

            if (array_key_exists('slug', $attributes) || array_key_exists('locale', $attributes)) {
                $this->validateSlug($entry, $attributes['slug'] ?? $entry->slug, $attributes['locale'] ?? $entry->locale);
            }

            $this->applyContent($entry, $data, $attributes);

            return $entry;
        }, 3);

        return ['collection' => $collection, 'record' => $collections->record($entry)];
    }

    /** @return array<string, mixed> */
    private function rules(): array
    {
        $taxonomySlugs = FilamentContent::taxonomies()->all()->keys()->all();
        $rules = [
            'title' => ['required_without:id', 'filled', 'string', 'max:255'],
            'slug' => ['sometimes', 'required', 'string', 'max:255'],
            'status' => ['sometimes', 'required', Rule::enum(PublicationStatus::class)],
            'author_id' => ['nullable', 'integer', Rule::exists(Author::class, 'id')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body_html' => ['nullable', 'string', 'max:200000'],
            'published_at' => ['nullable', 'date'],
            'scheduled_at' => ['nullable', 'date'],
            'seo' => ['array:meta_title,meta_description'],
            'seo.meta_title' => ['nullable', 'string', 'max:255'],
            'seo.meta_description' => ['nullable', 'string', 'max:320'],
            'term_ids' => [$taxonomySlugs === [] ? 'size:0' : 'array:'.implode(',', $taxonomySlugs), 'array'],
            'blocks' => ['array', 'list', 'max:100'],
            'blocks.*' => ['required', 'array:type,data'],
            'blocks.*.type' => ['required', 'string', Rule::in($this->writableBlocks())],
            'blocks.*.data' => ['required', 'array:content,level,citation'],
            'blocks.*.data.content' => ['required', 'string', 'max:16000'],
            'blocks.*.data.level' => ['sometimes', 'required', Rule::in(['h2', 'h3', 'h4'])],
            'blocks.*.data.citation' => ['sometimes', 'required', 'string', 'max:255'],
        ];

        $rules['locale'] = FilamentContent::locale()->enabled()
            ? ['sometimes', 'required', 'string', 'max:12', Rule::in(array_keys(FilamentContent::locale()->supported()))]
            : ['missing'];

        foreach ($taxonomySlugs as $slug) {
            $rules["term_ids.{$slug}"] = ['array', 'list', 'max:100'];
            $rules["term_ids.{$slug}.*"] = ['integer', 'min:1', Rule::exists(Term::class, 'id')->where('taxonomy', $slug)];
        }

        return $rules;
    }

    /** @return list<string> */
    private function writableBlocks(): array
    {
        if (! FilamentContent::modules()->enabled('block_builder')) {
            return [];
        }

        $types = ['heading' => HeadingBlock::class, 'paragraph' => ParagraphBlock::class, 'quote' => QuoteBlock::class];

        return array_keys(array_filter($types, function (string $class, string $name): bool {
            $block = FilamentContent::blocks()->get($name);

            return $block !== null && $block::class === $class;
        }, ARRAY_FILTER_USE_BOTH));
    }

    private function validateSlug(ContentEntry $entry, string $slug, ?string $locale): void
    {
        $unique = Rule::unique(ContentEntry::class, 'slug')->where('content_type', $entry->content_type)->ignore($entry->id);
        $unique->where(function ($query) use ($locale): void {
            if ($locale === FilamentContent::locale()->default()) {
                $query->where(fn ($query) => $query->where('locale', $locale)->orWhereNull('locale'));
            } else {
                $query->where('locale', $locale);
            }
        });

        Validator::validate(['slug' => $slug], [
            'slug' => ['required', 'max:255', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $unique],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $attributes
     */
    private function applyContent(ContentEntry $entry, array $data, array $attributes): void
    {
        $content = $entry->data ?? [];

        if (array_key_exists('body_html', $data)) {
            if (($data['blocks'] ?? $entry->blocks()) !== []) {
                throw ValidationException::withMessages(['body_html' => 'Clear the existing blocks with blocks: [] to switch to rich text.']);
            }

            $content['body'] = $data['body_html'] === null ? null : app(HtmlSanitizerInterface::class)->sanitize($data['body_html']);
        }

        foreach (Arr::only($data, ['blocks', 'excerpt']) as $key => $value) {
            $content[$key] = $value;
        }

        if ($content !== ($entry->data ?? [])) {
            $attributes['data'] = $content;
        }

        if (isset($data['seo'])) {
            $attributes['seo'] = array_replace($entry->seo ?? [], $data['seo']);
        }

        $original = clone $entry;
        $entry->fill($attributes);

        if ($entry->status === PublicationStatus::Scheduled && $entry->scheduled_at === null) {
            throw ValidationException::withMessages(['scheduled_at' => 'Scheduled entries require a scheduled date.']);
        }

        $terms = $data['term_ids'] ?? [];
        $previous = $terms === [] || ! $entry->exists ? [] : $entry->taxonomySnapshot();
        $changedTerms = [];

        foreach ($terms as $taxonomy => $ids) {
            $ids = array_values(array_unique(array_map('intval', $ids)));
            sort($ids);
            $oldIds = $previous[$taxonomy] ?? [];
            sort($oldIds);

            if ($ids !== $oldIds) {
                $changedTerms[$taxonomy] = $ids;
            }
        }

        if ($entry->exists && ($entry->isDirty() || $changedTerms !== [])) {
            $original->storeRevision();
        }

        $entry->save();

        foreach ($changedTerms as $taxonomy => $ids) {
            $entry->syncTaxonomyTerms($taxonomy, $ids);
        }
    }
}
