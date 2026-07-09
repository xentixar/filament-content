@extends($fcTheme->layout('app'))

@php
    $pageTitle = 'Blog - '.config('app.name');
    $pageDescription = 'Explore insights, product updates, and practical guides from '.config('app.name').'.';
@endphp

@section('title', $pageTitle)

@push('meta')
    @include($fcTheme->component('page-seo'), [
        'title' => $pageTitle,
        'description' => $pageDescription,
        'url' => route('filament-content.blog.index'),
        'structuredData' => [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.name'),
            'url' => route('filament-content.blog.index'),
            'description' => $pageDescription,
        ],
    ])
@endpush

@section('content')
    <section class="blog-hero">
        <div class="container container--wide">
            <h1 class="blog-hero__title">Catch Up with Our Latest Articles</h1>
            <p class="blog-hero__subtitle">Explore insights, product updates, and practical guides from {{ config('app.name') }}.</p>
        </div>
    </section>

    <div class="container container--wide blog-main">
        @include($fcTheme->component('post-list'))
    </div>

    @include($fcTheme->component('newsletter'))
@endsection
