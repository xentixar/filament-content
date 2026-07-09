@extends($fcTheme->layout('app'))

@section('title', $post->metaTitle().' - '.config('app.name'))

@push('meta')
    @include($fcTheme->component('entry-seo'), ['post' => $post])
@endpush

@section('content')
    <div class="container container--wide article-page">
        <article class="article">
            <header>
                <h1>{{ $post->title }}</h1>

                <p class="article-meta">
                    @if ($post->published_at)
                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>
                        <span aria-hidden="true"> · </span>
                    @endif
                    {{ $post->readingTime() }} min
                    @if ($post->author)
                        <span aria-hidden="true"> · </span>{{ $post->author->name }}
                    @endif
                </p>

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

            @if ($featuredImage = $post->featuredImageUrl())
                <figure class="featured-image">
                    <img src="{{ $featuredImage }}" alt="{{ $post->title }}" loading="lazy">
                </figure>
            @endif

            @if ($post->excerpt())
                <p class="article-lead">{{ $post->excerpt() }}</p>
            @endif

            @if ($post->body())
                <div class="post-body">
                    {!! $post->body() !!}
                </div>
            @endif
        </article>

        @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('comments') && (! $post->isPasswordProtected() || $post->hasPasswordAccess()))
            @include($fcTheme->component('comments'), ['post' => $post])
        @endif

        <a href="{{ route('filament-content.blog.index') }}" class="back-link">← Back to blog</a>
    </div>
@endsection
