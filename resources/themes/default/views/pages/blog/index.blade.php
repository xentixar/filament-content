@extends('filament-content-themes.default::layouts.app')

@section('title', 'Blog — '.config('app.name'))

@section('content')
    <h1>Blog</h1>

    @if ($posts->isEmpty())
        <p class="muted">No posts published yet.</p>
    @else
        <ul class="post-list">
            @foreach ($posts as $post)
                <li>
                    <h2>
                        <a href="{{ $post->url() }}">{{ $post->title }}</a>
                    </h2>

                    @if ($post->published_at)
                        <p class="post-meta">
                            {{ $post->published_at->format('F j, Y') }}
                            @if ($post->author)
                                · {{ $post->author->name }}
                            @endif
                        </p>
                    @endif

                    @if ($post->excerpt())
                        <p>{{ $post->excerpt() }}</p>
                    @endif
                </li>
            @endforeach
        </ul>

        {{ $posts->links() }}
    @endif
@endsection
