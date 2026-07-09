<?php

namespace Xentixar\FilamentContent\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Http\Concerns\SyncsContentEntryTaxonomies;
use Xentixar\FilamentContent\Http\Requests\Api\UpsertBlogPostRequest;
use Xentixar\FilamentContent\Http\Resources\ContentEntryResource;
use Xentixar\FilamentContent\Models\ContentEntry;

class BlogPostController extends Controller
{
    use SyncsContentEntryTaxonomies;

    public function index(Request $request): AnonymousResourceCollection
    {
        $posts = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->forLocale($this->resolvedLocale($request))
            ->with('author')
            ->latest('published_at')
            ->paginate();

        return ContentEntryResource::collection($posts);
    }

    public function show(Request $request, string $slug): ContentEntryResource
    {
        $post = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->forLocale($this->resolvedLocale($request))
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
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        $attributes = $this->entryAttributes($data);
        $attributes['content_type'] = BlogPost::slug();
        $attributes['author_id'] = $user->getKey();
        $attributes['slug'] ??= Str::slug((string) $attributes['title']);

        if (FilamentContent::modules()->enabled('localization')) {
            $attributes['locale'] ??= FilamentContent::locale()->default();
        }

        $post = new ContentEntry($attributes);
        $post->save();
        $this->syncTaxonomies($post, $data);

        return (new ContentEntryResource($post->load(['author', 'terms'])))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpsertBlogPostRequest $request, string $slug): ContentEntryResource
    {
        $post = $this->findWritablePost($request, $slug);
        $data = $request->validated();

        $post->storeRevision();
        $post->update($this->entryAttributes($data));
        $this->syncTaxonomies($post, $data);

        return new ContentEntryResource($post->load(['author', 'terms']));
    }

    public function destroy(Request $request, string $slug): JsonResponse
    {
        $this->findWritablePost($request, $slug)->delete();

        return response()->json(null, 204);
    }

    protected function findWritablePost(Request $request, string $slug): ContentEntry
    {
        return ContentEntry::query()
            ->ofType(BlogPost::slug())
            ->forLocale($this->resolvedLocale($request))
            ->where('slug', $slug)
            ->firstOrFail();
    }

    protected function resolvedLocale(Request $request): ?string
    {
        return FilamentContent::locale()->resolve($request->query('locale'));
    }
}
