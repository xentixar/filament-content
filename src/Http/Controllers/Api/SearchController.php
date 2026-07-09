<?php

namespace Xentixar\FilamentContent\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Http\Resources\ContentEntryResource;

class SearchController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = (string) $request->query('q', '');

        $posts = FilamentContent::search()
            ->search(
                $query,
                BlogPost::slug(),
                FilamentContent::locale()->resolve($request->query('locale')),
            )
            ->with('author')
            ->latest('published_at')
            ->paginate();

        return ContentEntryResource::collection($posts);
    }
}
