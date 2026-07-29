<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\View;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;

class BlogPostController extends Controller
{
    public function index(): ViewContract
    {
        $posts = $this->paginateBlogIndex(
            ContentEntry::query()
                ->published()
                ->ofType(BlogPost::slug())
                ->forLocale()
                ->with(['author', 'terms'])
                ->latest('published_at')
        );

        $theme = FilamentContent::themes()->active();

        return View::make($theme->page('blog.index'), compact('posts'));
    }

    public function show(string $slug): ViewContract
    {
        $post = $this->findPublishedPost($slug);

        if (
            FilamentContent::modules()->enabled('analytics')
            && config('filament-content.analytics.track_views', true)
        ) {
            $post->recordView();
        }

        $theme = FilamentContent::themes()->active();

        if ($post->isPasswordProtected() && ! $post->hasPasswordAccess()) {
            return View::make($theme->page('blog.password'), compact('post'));
        }

        return View::make($theme->page('blog.show'), compact('post'));
    }

    public function unlock(Request $request, string $slug): RedirectResponse
    {
        $post = $this->findPublishedPost($slug);

        if (! $post->isPasswordProtected()) {
            return redirect()->route('filament-content.blog.show', $slug);
        }

        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! $post->checkPassword($validated['password'])) {
            return redirect()
                ->route('filament-content.blog.show', $slug)
                ->withErrors(['password' => 'Incorrect password.']);
        }

        $post->grantPasswordAccess();

        return redirect()->route('filament-content.blog.show', $slug);
    }

    public function categoryArchive(string $slug): ViewContract
    {
        return $this->taxonomyArchive(Category::slug(), $slug);
    }

    public function tagArchive(string $slug): ViewContract
    {
        return $this->taxonomyArchive(Tag::slug(), $slug);
    }

    protected function taxonomyArchive(string $taxonomy, string $slug): ViewContract
    {
        $term = Term::query()
            ->forTaxonomy($taxonomy)
            ->where('slug', $slug)
            ->firstOrFail();

        $posts = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->forLocale()
            ->forTerm($term)
            ->with(['author', 'terms'])
            ->latest('published_at')
            ->paginate(12);

        $theme = FilamentContent::themes()->active();

        return View::make($theme->page('blog.taxonomy'), compact('term', 'posts'));
    }

    protected function findPublishedPost(string $slug): ContentEntry
    {
        return ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->forLocale()
            ->where('slug', $slug)
            ->with(['author', 'terms', 'approvedComments'])
            ->firstOrFail();
    }

    /**
     * Page 1: 13 posts (1 recent + 12 grid). Later pages: 12 posts.
     *
     * @param  Builder<ContentEntry>  $query
     * @return LengthAwarePaginatorContract<int, ContentEntry>
     */
    protected function paginateBlogIndex(Builder $query): LengthAwarePaginatorContract
    {
        $firstPageSize = 13;
        $pageSize = 12;
        $page = max(1, (int) Paginator::resolveCurrentPage());
        $total = (clone $query)->toBase()->getCountForPagination();

        $lastPage = $total <= $firstPageSize
            ? 1
            : 1 + (int) ceil(($total - $firstPageSize) / $pageSize);

        $page = min($page, max($lastPage, 1));
        $offset = $page === 1 ? 0 : $firstPageSize + ($page - 2) * $pageSize;
        $limit = $page === 1 ? $firstPageSize : $pageSize;

        $items = (clone $query)->skip($offset)->take($limit)->get();

        return new class($items, $total, $limit, $page, ['path' => Paginator::resolveCurrentPath(), 'pageName' => 'page', 'query' => request()->query()], $lastPage) extends LengthAwarePaginator
        {
            /** @param  array<string, mixed>  $options */
            public function __construct($items, $total, $perPage, $currentPage, array $options, int $lastPage)
            {
                parent::__construct($items, $total, $perPage, $currentPage, $options);

                $this->lastPage = max($lastPage, 1);
            }
        };
    }
}
