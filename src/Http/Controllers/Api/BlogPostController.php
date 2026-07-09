<?php

namespace Xentixar\FilamentContent\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Http\Concerns\SyncsContentEntryTaxonomies;
use Xentixar\FilamentContent\Http\Requests\Api\UpsertBlogPostRequest;
use Xentixar\FilamentContent\Http\Resources\ContentEntryResource;
use Xentixar\FilamentContent\Models\ContentEntry;

class BlogPostController extends Controller
{
    use SyncsContentEntryTaxonomies;

    public function index(): AnonymousResourceCollection
    {
        $posts = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->with('author')
            ->latest('published_at')
            ->paginate();

        return ContentEntryResource::collection($posts);
    }

    public function show(string $slug): ContentEntryResource
    {
        $post = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->where('slug', $slug)
            ->with(['author', 'terms'])
            ->firstOrFail();

        if ($post->isPasswordProtected()) {
            throw new AccessDeniedHttpException('This post is password protected.');
        }

        return new ContentEntryResource($post);
    }

    public function store(UpsertBlogPostRequest $request): JsonResponse
    {
        $data = $request->validated();
        $attributes = $this->entryAttributes($data);
        $attributes['content_type'] = BlogPost::slug();
        $attributes['author_id'] = $request->user()->getKey();
        $attributes['slug'] ??= Str::slug($attributes['title']);

        $post = ContentEntry::query()->create($attributes);
        $this->syncTaxonomies($post, $data);

        return (new ContentEntryResource($post->load(['author', 'terms'])))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpsertBlogPostRequest $request, string $slug): ContentEntryResource
    {
        $post = $this->findWritablePost($slug);
        $data = $request->validated();

        $post->storeRevision();
        $post->update($this->entryAttributes($data));
        $this->syncTaxonomies($post, $data);

        return new ContentEntryResource($post->load(['author', 'terms']));
    }

    public function destroy(string $slug): JsonResponse
    {
        $this->findWritablePost($slug)->delete();

        return response()->json(null, 204);
    }

    protected function findWritablePost(string $slug): ContentEntry
    {
        return ContentEntry::query()
            ->ofType(BlogPost::slug())
            ->where('slug', $slug)
            ->firstOrFail();
    }
}
