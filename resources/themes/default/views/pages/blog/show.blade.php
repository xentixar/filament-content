@extends('filament-content-themes.default::layouts.app')

@section('title', ($post->seo['meta_title'] ?? $post->title).' — '.config('app.name'))

@push('meta')
    @if ($description = $post->seo['meta_description'] ?? $post->excerpt())
        <meta name="description" content="{{ $description }}">
    @endif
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

        @if ($post->body())
            <div class="post-body">
                {!! $post->body() !!}
            </div>
        @endif
    </article>

    <p>
        <a href="{{ route('filament-content.blog.index') }}">← Back to blog</a>
    </p>
@endsection
