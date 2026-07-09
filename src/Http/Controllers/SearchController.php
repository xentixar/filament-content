<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\View;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;

class SearchController extends Controller
{
    public function index(Request $request): ViewContract
    {
        $query = (string) $request->query('q', '');

        $posts = FilamentContent::search()
            ->search($query, BlogPost::slug())
            ->with(['author', 'terms'])
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $theme = FilamentContent::themes()->active();

        return View::make($theme->page('blog.search'), compact('posts', 'query'));
    }
}
