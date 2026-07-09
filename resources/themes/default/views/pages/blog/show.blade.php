@extends('filament-content-themes.default::layouts.app')

@section('title', $post->metaTitle().' - '.config('app.name'))

@push('meta')
    @include('filament-content-themes.default::components.entry-seo', ['post' => $post])
@endpush

@section('content')
    <article>
        <header>
            <h1>{{ $post->title }}</h1>

            <p class="post-meta">
                @if ($post->published_at)
                    {{ $post->published_at->format('F j, Y') }}
                @endif
                @if ($post->author)
                    · {{ $post->author->name }}
                @endif
            </p>

            @if ($post->terms->isNotEmpty())
                <p>
                    @foreach ($post->terms as $term)
                        @if ($url = $term->url())
                            <a href="{{ $url }}" class="badge">{{ $term->name }}</a>
                        @else
                            <span class="badge">{{ $term->name }}</span>
                        @endif
                    @endforeach
                </p>
            @endif
        </header>

        @if ($post->excerpt())
            <p class="muted">{{ $post->excerpt() }}</p>
        @endif

        @if ($featuredImage = $post->featuredImageUrl())
            <figure class="featured-image">
                <img src="{{ $featuredImage }}" alt="{{ $post->title }}" loading="lazy">
            </figure>
        @endif

        @if ($post->body())
            <div class="post-body">
                {!! $post->body() !!}
            </div>
        @endif
    </article>

    @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('comments') && (! $post->isPasswordProtected() || $post->hasPasswordAccess()))
        @include('filament-content-themes.default::components.comments', ['post' => $post])
    @endif

    <p>
        <a href="{{ route('filament-content.blog.index') }}">← Back to blog</a>
    </p>
@endsection
