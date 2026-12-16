<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Xentixar\FilamentContent\Mcp\ContentCollections;

#[IsReadOnly]
#[IsOpenWorld(false)]
class ListContent extends ContentTool
{
    protected string $name = 'list_content';

    protected string $description = 'List record summaries in a collection, including draft entries. Use describe_content to get collection names and read_content for full records.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'collection' => $schema->string()->description('Collection key from describe_content.')->required(),
            'search' => $schema->string()->description('Search entries by title, comments by author name, subscribers by email, or other records by name.'),
            'page' => $schema->integer()->min(1)->default(1),
            'per_page' => $schema->integer()->min(1)->max(50)->default(20),
        ];
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        $data = $request->validate([
            'collection' => ['required', 'string', Rule::in(array_keys($collections->labels()))],
            'search' => ['sometimes', 'required', 'string', 'max:150'],
            'page' => ['sometimes', 'required', 'integer', 'min:1', 'max:1000000'],
            'per_page' => ['sometimes', 'required', 'integer', 'between:1,50'],
        ]);

        $collection = $data['collection'];
        $collections->authorize($request, $collection);
        $query = $collections->query($collection);

        if (isset($data['search'])) {
            $column = match (true) {
                str_starts_with($collection, 'entries:') => 'title',
                $collection === 'comments' => 'author_name',
                $collection === 'newsletter' => 'email',
                default => 'name',
            };
            $query->whereLike($column, '%'.$data['search'].'%');
        }

        $page = $query->orderBy('id')->simplePaginate($data['per_page'] ?? 20, ['*'], 'page', $data['page'] ?? 1);

        return [
            'collection' => $collection,
            'items' => array_map(fn ($record) => $collections->record($record, summary: true), $page->items()),
            'page' => $page->currentPage(),
            'next_page' => $page->hasMorePages() ? $page->currentPage() + 1 : null,
        ];
    }
}
