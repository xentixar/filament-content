@extends($fcTheme->layout('app'))

@php
    $pageTitle = ($query ? 'Search: '.$query : 'Search').' — '.config('app.name');
    $pageDescription = $query !== ''
        ? ($posts->total() === 1
            ? '1 article matched your search for “'.$query.'”.'
            : $posts->total().' articles matched your search for “'.$query.'”.')
        : 'Search blog articles by title, excerpt, or content on '.config('app.name').'.';
@endphp

@section('title', $pageTitle)

@push('meta')
    @include($fcTheme->component('page-seo'), [
        'title' => $pageTitle,
        'description' => $pageDescription,
        'url' => request()->fullUrl(),
        'robots' => $query === '' ? 'noindex, follow' : null,
    ])
@endpush

@section('content')
    @include($fcTheme->component('archive-hero'), [
        'eyebrow' => 'Search',
        'title' => $query !== '' ? 'Results for “'.$query.'”' : 'Search Articles',
        'subtitle' => $query !== ''
            ? ($posts->total() === 1 ? '1 article matched your search.' : $posts->total().' articles matched your search.')
            : 'Find posts by title, excerpt, or body content.',
        'below' => view($fcTheme->component('search-form'), ['query' => $query])->render(),
    ])

    <div class="container container--wide blog-main">
        @if ($query === '')
            <div class="empty-state">
                <p class="empty-state__title">Start typing to search</p>
                <p class="empty-state__text">Enter a keyword above to browse matching articles from the blog.</p>
            </div>
        @else
            @include($fcTheme->component('post-list'), [
                'featured' => false,
                'emptyMessage' => 'No posts matched “'.$query.'”. Try a different keyword or browse all articles.',
                'emptyTitle' => 'No results found',
            ])
        @endif
    </div>

    @include($fcTheme->component('newsletter'))
@endsection
