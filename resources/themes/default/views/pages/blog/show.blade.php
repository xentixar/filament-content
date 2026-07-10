@extends($fcTheme->layout('app'))

@section('title', $post->metaTitle().' - '.config('app.name'))

@push('meta')
    @include($fcTheme->component('entry-seo'), ['post' => $post])
@endpush

@section('content')
    @php($toc = $post->body() ? $post->tableOfContents() : [])

    <div class="container container--wide article-page">
        <article class="article">
            <header>
                <h1>{{ $post->title }}</h1>

                @include($fcTheme->component('post-meta'), ['post' => $post, 'context' => 'article'])

                @if ($post->terms->isNotEmpty())
                    <div class="badge-row">
                        @foreach ($post->terms as $term)
                            @if ($url = $term->url())
                                <a href="{{ $url }}" class="tag">{{ $term->name }}</a>
                            @else
                                <span class="tag">{{ $term->name }}</span>
                            @endif
                        @endforeach
                    </div>
                @endif
            </header>

            @if ($post->excerpt())
                <p class="article-lead">{{ $post->excerpt() }}</p>
            @endif

            @if ($featuredImage = $post->featuredImageUrl())
                <figure class="featured-image">
                    <img src="{{ $featuredImage }}" alt="{{ $post->title }}" loading="lazy">
                </figure>
            @endif

            @if ($post->body())
                <div @class(['article__content', 'article__content--with-toc' => $toc !== []])>
                    @if ($toc !== [])
                        @include($fcTheme->component('table-of-contents'), ['items' => $toc])
                    @endif

                    <div class="post-body">
                        {!! $post->bodyWithHeadingIds() ?? $post->body() !!}
                    </div>
                </div>
            @endif

            @if ($post->authorName())
                @include($fcTheme->component('author-section'), ['post' => $post])
            @endif

            @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('comments') && (! $post->isPasswordProtected() || $post->hasPasswordAccess()))
                @include($fcTheme->component('comments'), ['post' => $post])
            @endif

            <a href="{{ route('filament-content.blog.index') }}" class="back-link">← Back to blog</a>
        </article>
    </div>
@endsection
