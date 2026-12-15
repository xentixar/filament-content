<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Xentixar\FilamentContent\Mcp\ContentCollections;
use Xentixar\FilamentContent\Models\Author;

#[IsDestructive]
#[IsOpenWorld(false)]
class SaveAuthor extends ContentTool
{
    protected string $name = 'save_author';

    protected string $description = 'Create an author with a name, or update the supplied fields of an existing author by ID.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->min(1)->description('Author ID for updates. Omit to create.'),
            'name' => $schema->string()->max(255),
            'bio' => $schema->string()->nullable(),
        ];
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        $collections->authorize($request, 'authors', write: true);
        $data = $request->validate([
            'id' => ['sometimes', 'required', 'integer', 'min:1'],
            'name' => ['required_without:id', 'filled', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:16000'],
        ]);

        $author = DB::transaction(function () use ($data): Author {
            $author = isset($data['id']) ? Author::query()->lockForUpdate()->find((int) $data['id']) : new Author;

            if ($author === null) {
                throw ValidationException::withMessages(['id' => 'Author not found.']);
            }

            $author->fill(Arr::except($data, ['id']))->save();

            return $author;
        }, 3);

        return ['collection' => 'authors', 'record' => $collections->record($author)];
    }
}
