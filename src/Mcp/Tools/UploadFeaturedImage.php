<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use RuntimeException;
use Throwable;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Mcp\ContentCollections;
use Xentixar\FilamentContent\Media\MediaPath;
use Xentixar\FilamentContent\Models\ContentEntry;

#[IsDestructive]
#[IsOpenWorld(false)]
class UploadFeaturedImage extends ContentTool
{
    private const MAX_IMAGE_BYTES = 4 * 1024 * 1024;

    protected string $name = 'upload_featured_image';

    protected string $description = 'Upload a JPEG, PNG, or WebP image up to 4 MiB and set it as an existing blog post’s featured image, replacing any current featured image.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'post_id' => $schema->integer()->min(1)->description('Blog post ID from list_content.')->required(),
            'filename' => $schema->string()->max(180)->description('Original filename, for example cover.jpeg.')->required(),
            'image_base64' => $schema->string()->max($this->encodedLimit())->description('Base64 image bytes. Send the contents of the file without a data URL prefix.')->required(),
        ];
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        if (! FilamentContent::modules()->enabled('media') || ! FilamentContent::contentTypes()->has(BlogPost::slug())) {
            throw ValidationException::withMessages(['post_id' => 'Featured image uploads require the media module and the blog post content type.']);
        }

        $collection = 'entries:'.BlogPost::slug();
        $collections->authorize($request, $collection, write: true);

        $data = $request->validate([
            'post_id' => ['required', 'integer', 'min:1'],
            'filename' => ['required', 'string', 'max:180'],
            'image_base64' => ['required', 'string', 'max:'.$this->encodedLimit()],
        ]);

        $query = ContentEntry::query()->ofType(BlogPost::slug())->whereKey((int) $data['post_id']);

        if (! $query->exists()) {
            throw ValidationException::withMessages(['post_id' => 'Blog post not found.']);
        }

        $image = base64_decode($data['image_base64'], strict: true);
        $info = $image !== false && strlen($image) <= self::MAX_IMAGE_BYTES ? @getimagesizefromstring($image) : false;
        $extension = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            default => null,
        };

        if ($image === false || $extension === null) {
            throw ValidationException::withMessages(['image_base64' => 'Provide a base64-encoded JPEG, PNG, or WebP image up to 4 MiB.']);
        }

        $disk = Storage::disk(MediaPath::disk());
        $directory = trim(MediaPath::directory().'/mcp/'.Str::uuid(), '/');
        $filename = FilamentContent::config('media.preserve_filenames', true)
            ? MediaPath::slugFilename($data['filename'], $extension, $disk, $directory)
            : 'image.'.$extension;
        $path = $directory.'/'.$filename;

        try {
            if (! $disk->put($path, $image)) {
                throw new RuntimeException('Unable to store the featured image.');
            }

            $entry = DB::transaction(function () use ($query, $path): ContentEntry {
                $entry = (clone $query)->lockForUpdate()->first();

                if ($entry === null) {
                    throw ValidationException::withMessages(['post_id' => 'Blog post not found.']);
                }

                $entry->storeRevision();

                if (! $entry->update(['data' => [...($entry->data ?? []), 'featured_image' => $path]])) {
                    throw new RuntimeException('Unable to attach the featured image to the blog post.');
                }

                return $entry;
            }, 3);
        } catch (Throwable $exception) {
            try {
                $disk->delete($path);
            } catch (Throwable $cleanupException) {
                report($cleanupException);
            }

            throw $exception;
        }

        return [
            'collection' => $collection,
            'id' => $entry->id,
            'featured_image_url' => $entry->featuredImageUrl(),
        ];
    }

    private function encodedLimit(): int
    {
        return 4 * intdiv(self::MAX_IMAGE_BYTES + 2, 3);
    }
}
