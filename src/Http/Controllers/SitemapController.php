<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $posts = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->forLocale()
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at']);

        $urls = collect([
            [
                'loc' => route('filament-content.blog.index'),
                'lastmod' => $posts->max('updated_at')?->toAtomString(),
            ],
        ]);

        foreach ($posts as $post) {
            $urls->push([
                'loc' => $post->url(),
                'lastmod' => $post->updated_at?->toAtomString() ?? now()->toAtomString(),
            ]);
        }

        return response()
            ->view('filament-content::seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
