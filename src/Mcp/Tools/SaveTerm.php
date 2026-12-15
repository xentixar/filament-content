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
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Mcp\ContentCollections;
use Xentixar\FilamentContent\Models\Term;

#[IsDestructive]
#[IsOpenWorld(false)]
class SaveTerm extends ContentTool
{
    protected string $name = 'save_term';

    protected string $description = 'Create or update a taxonomy term such as a category or tag. Omit ID to create with a name. Supply ID to patch an existing term in the same taxonomy.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'taxonomy' => $schema->string()->description('Registered taxonomy slug, for example category or tag.')->required(),
            'id' => $schema->integer()->min(1),
            'name' => $schema->string()->max(255),
            'slug' => $schema->string()->max(255)->description('Defaults to a slug based on the name on create.'),
            'description' => $schema->string()->nullable(),
            'parent_id' => $schema->integer()->min(1)->nullable()->description('Parent ID in a hierarchical taxonomy. Null clears the parent.'),
        ];
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        $data = $request->validate([
            'taxonomy' => ['required', 'string', Rule::in(FilamentContent::taxonomies()->all()->keys()->all())],
            'id' => ['sometimes', 'required', 'integer', 'min:1'],
            'name' => ['required_without:id', 'filled', 'string', 'max:255'],
            'slug' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:16000'],
            'parent_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $taxonomy = $data['taxonomy'];
        $collection = 'terms:'.$taxonomy;
        $collections->authorize($request, $collection, write: true);

        $term = DB::transaction(function () use ($data, $taxonomy): Term {
            $term = isset($data['id'])
                ? Term::query()->forTaxonomy($taxonomy)->lockForUpdate()->find((int) $data['id'])
                : new Term(['taxonomy' => $taxonomy]);

            if ($term === null) {
                throw ValidationException::withMessages(['id' => 'Term not found in this taxonomy.']);
            }

            $attributes = Arr::except($data, ['taxonomy', 'id']);

            if (! $term->exists) {
                $attributes['slug'] ??= Str::slug($data['name']);
            }

            if (array_key_exists('slug', $attributes)) {
                Validator::validate($attributes, [
                    'slug' => ['required', 'max:255', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/',
                        Rule::unique(Term::class, 'slug')->where('taxonomy', $taxonomy)->ignore($term->id)],
                ]);
            }

            if (isset($attributes['parent_id'])) {
                $this->validateParent($term, (int) $attributes['parent_id']);
            }

            $term->fill($attributes)->save();

            return $term;
        }, 3);

        return ['collection' => $collection, 'record' => $collections->record($term)];
    }

    private function validateParent(Term $term, int $parentId): void
    {
        $taxonomy = FilamentContent::taxonomies()->get($term->taxonomy);

        if ($taxonomy === null || ! $taxonomy::hierarchical()) {
            throw ValidationException::withMessages(['parent_id' => 'This taxonomy does not support parents.']);
        }

        $seen = [$term->id => true];

        while ($parentId !== null) {
            if (isset($seen[$parentId])) {
                throw ValidationException::withMessages(['parent_id' => 'This parent would create a cycle.']);
            }

            $seen[$parentId] = true;
            $parent = Term::query()->forTaxonomy($term->taxonomy)->lockForUpdate()->find($parentId);

            if ($parent === null) {
                throw ValidationException::withMessages(['parent_id' => 'Parent must belong to the same taxonomy.']);
            }

            $parentId = $parent->parent_id;
        }
    }
}
