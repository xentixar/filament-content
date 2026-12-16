<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use RuntimeException;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Mcp\ContentCollections;
use Xentixar\FilamentContent\Models\ContentEntry;

#[IsDestructive]
#[IsIdempotent]
#[IsOpenWorld(false)]
class RemoveFeaturedImage extends ContentTool
{
    protected string $name = 'remove_featured_image';

    protected string $description = 'Remove the featured image from an existing blog post. The image file stays in storage for revisions. Succeeds if the post already has no featured image.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'post_id' => $schema->integer()->min(1)->description('Blog post ID from list_content.')->required(),
        ];
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        if (! FilamentContent::modules()->enabled('media') || ! FilamentContent::contentTypes()->has(BlogPost::slug())) {
            throw ValidationException::withMessages(['post_id' => 'Featured image removal requires the media module and the blog post content type.']);
        }

        $collection = 'entries:'.BlogPost::slug();
        $collections->authorize($request, $collection, write: true);

        $data = $request->validate(['post_id' => ['required', 'integer', 'min:1']]);
        $postId = (int) $data['post_id'];

        DB::transaction(function () use ($postId): void {
            $entry = ContentEntry::query()->ofType(BlogPost::slug())->lockForUpdate()->find($postId);

            if ($entry === null) {
                throw ValidationException::withMessages(['post_id' => 'Blog post not found.']);
            }

            $content = $entry->data ?? [];

            if (blank($content['featured_image'] ?? null)) {
                return;
            }

            $entry->storeRevision();
            unset($content['featured_image']);

            if (! $entry->update(['data' => $content])) {
                throw new RuntimeException('Unable to remove the featured image from the blog post.');
            }
        }, 3);

        return [
            'collection' => $collection,
            'id' => $postId,
            'featured_image_url' => null,
        ];
    }
}
