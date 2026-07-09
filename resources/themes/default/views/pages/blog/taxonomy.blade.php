@extends($fcTheme->layout('app'))

@php
    $taxonomyLabel = $term->taxonomy === 'category' ? 'Category' : 'Tag';
    $articleCount = $posts->total();
    $countLabel = $articleCount === 1 ? '1 article' : $articleCount.' articles';
    $pageTitle = $term->name.' - '.config('app.name');
    $pageDescription = $term->description ?: 'Browse '.$countLabel.' filed under '.$term->name.' on '.config('app.name').'.';
    $pageUrl = $term->url() ?? url()->current();
@endphp

@section('title', $pageTitle)

@push('meta')
    @include($fcTheme->component('page-seo'), [
        'title' => $pageTitle,
        'description' => $pageDescription,
        'url' => $pageUrl,
        'structuredData' => [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $term->name,
            'description' => $pageDescription,
            'url' => $pageUrl,
        ],
    ])
@endpush

@section('content')
    @include($fcTheme->component('archive-hero'), [
        'eyebrow' => $taxonomyLabel,
        'title' => $term->name,
        'subtitle' => $term->description ?: 'Browse all posts filed under this '.$term->taxonomy.'.',
        'meta' => $articleCount > 0 ? $countLabel : null,
    ])

    <div class="container container--wide blog-main">
        @if ($articleCount > 0)
            <h2 class="section__label">{{ $taxonomyLabel }} Archive ({{ str_pad((string) $articleCount, 2, '0', STR_PAD_LEFT) }})</h2>
        @endif

        @include($fcTheme->component('post-list'), [
            'featured' => false,
            'emptyMessage' => 'No posts have been published in this '.$term->taxonomy.' yet.',
            'emptyTitle' => 'No posts yet',
        ])
    </div>

    @include($fcTheme->component('newsletter'))
@endsection
