<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Xentixar\FilamentContent\Mcp\ContentCollections;

#[IsReadOnly]
#[IsOpenWorld(false)]
class ReadContent extends ContentTool
{
    protected string $name = 'read_content';

    protected string $description = 'Read the full content record by collection and numeric ID.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'collection' => $schema->string()->description('Collection key from describe_content.')->required(),
            'id' => $schema->integer()->min(1)->required(),
        ];
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        $data = $request->validate([
            'collection' => ['required', 'string', Rule::in(array_keys($collections->labels()))],
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $collection = $data['collection'];
        $collections->authorize($request, $collection);
        $record = $collections->query($collection)->find((int) $data['id']);

        if ($record === null) {
            throw ValidationException::withMessages(['id' => 'No record with this ID exists in the selected collection.']);
        }

        return ['collection' => $collection, 'record' => $collections->record($record)];
    }
}
