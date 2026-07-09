@extends($fcTheme->layout('app'))

@php
    $pageTitle = $post->metaTitle().' - '.config('app.name');
@endphp

@section('title', $pageTitle)

@push('meta')
    @include($fcTheme->component('page-seo'), [
        'title' => $pageTitle,
        'description' => 'This post is password protected on '.config('app.name').'.',
        'url' => $post->url(),
        'robots' => 'noindex, nofollow',
    ])
@endpush

@section('content')
    <div class="container">
        <div class="panel">
            <h1>{{ $post->title }}</h1>
            <p class="muted" style="margin: 0.5rem 0 1.25rem;">This post is password protected.</p>

            <form method="post" action="{{ route('filament-content.blog.unlock', $post->slug) }}" class="form-stack">
                @csrf
                <label for="password">Password</label>
                <input id="password" class="input" type="password" name="password" required>
                @error('password')<p class="form-error">{{ $message }}</p>@enderror
                <button type="submit" class="button">Unlock</button>
            </form>
        </div>

        <a href="{{ route('filament-content.blog.index') }}" class="back-link">← Back to blog</a>
    </div>
@endsection
