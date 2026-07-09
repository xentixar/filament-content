@extends('filament-content-themes.default::layouts.app')

@section('title', ($query ? 'Search: '.$query : 'Search').' — '.config('app.name'))

@section('content')
    <h1>Search</h1>

    <form method="get" action="{{ route('filament-content.blog.search') }}" style="margin-bottom: 2rem;">
        <label for="q" class="muted">Search posts</label>
        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
            <input
                id="q"
                type="search"
                name="q"
                value="{{ $query }}"
                placeholder="Search by title or content..."
                style="flex: 1; padding: 0.5rem 0.75rem; border: 1px solid var(--border); border-radius: 0.375rem; background: var(--surface); color: var(--text);"
            >
            <button type="submit" style="padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: 0.375rem; background: var(--surface); color: var(--text); cursor: pointer;">
                Search
            </button>
        </div>
    </form>

    @if ($query === '')
        <p class="muted">Enter a search term to find posts.</p>
    @else
        <p class="muted">Results for “{{ $query }}”</p>

        @include('filament-content-themes.default::components.post-list', [
            'emptyMessage' => 'No posts matched your search.',
        ])
    @endif
@endsection
