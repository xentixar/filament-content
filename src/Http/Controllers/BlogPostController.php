<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;

class BlogPostController extends Controller
{
    public function index(): View
    {
        $posts = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->with('author')
            ->latest('published_at')
            ->paginate(12);

        $theme = FilamentContent::themes()->active();

        return view($theme->page('blog.index'), compact('posts'));
    }

    public function show(string $slug): View
    {
        $post = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->where('slug', $slug)
            ->with(['author', 'terms'])
            ->firstOrFail();

        $theme = FilamentContent::themes()->active();

        return view($theme->page('blog.show'), compact('post'));
    }

    public function categoryArchive(string $slug): View
    {
        return $this->taxonomyArchive(Category::slug(), $slug);
    }

    public function tagArchive(string $slug): View
    {
        return $this->taxonomyArchive(Tag::slug(), $slug);
    }

    protected function taxonomyArchive(string $taxonomy, string $slug): View
    {
        $term = Term::query()
            ->forTaxonomy($taxonomy)
            ->where('slug', $slug)
            ->firstOrFail();

        $posts = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->forTerm($term)
            ->with('author')
            ->latest('published_at')
            ->paginate(12);

        $theme = FilamentContent::themes()->active();

        return view($theme->page('blog.taxonomy'), compact('term', 'posts'));
    }
}
