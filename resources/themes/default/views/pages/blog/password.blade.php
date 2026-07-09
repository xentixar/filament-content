@extends('filament-content-themes.default::layouts.app')

@section('title', $post->title.' - '.config('app.name'))

@section('content')
    <article>
        <header>
            <h1>{{ $post->title }}</h1>
            <p class="muted">This post is password protected.</p>
        </header>

        <form method="post" action="{{ route('filament-content.blog.unlock', $post->slug) }}" style="max-width: 24rem;">
            @csrf

            <label for="password" style="display: block; margin-bottom: 0.5rem;">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                style="width: 100%; padding: 0.5rem 0.75rem; margin-bottom: 0.75rem; border: 1px solid var(--border); border-radius: 0.375rem; background: var(--surface); color: var(--text);"
            >

            @error('password')
                <p style="color: #dc2626; margin: 0 0 0.75rem;">{{ $message }}</p>
            @enderror

            <button type="submit" style="padding: 0.5rem 1rem; border: 0; border-radius: 0.375rem; background: var(--accent); color: #fff; cursor: pointer;">
                Unlock
            </button>
        </form>
    </article>

    <p>
        <a href="{{ route('filament-content.blog.index') }}">← Back to blog</a>
    </p>
@endsection
