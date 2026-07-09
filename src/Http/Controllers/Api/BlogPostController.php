<?php

namespace Xentixar\FilamentContent\Http\Controllers\Api;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Http\Resources\ContentEntryResource;
use Xentixar\FilamentContent\Models\ContentEntry;

class BlogPostController extends Controller
{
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
}
