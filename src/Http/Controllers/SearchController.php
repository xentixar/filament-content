<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = (string) $request->query('q', '');

        $posts = FilamentContent::search()
            ->search($query, BlogPost::slug())
            ->with(['author', 'terms'])
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $theme = FilamentContent::themes()->active();

        return view($theme->page('blog.search'), compact('posts', 'query'));
    }
}
