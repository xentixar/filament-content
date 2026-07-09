<form method="get" action="{{ route('filament-content.blog.search') }}" class="search-bar" role="search">
    <label class="sr-only" for="blog-search">Search posts</label>
    <input
        id="blog-search"
        class="search-bar__input"
        type="search"
        name="q"
        value="{{ $query ?? request('q') }}"
        placeholder="Search by title, excerpt, or content…"
        autocomplete="off"
    >
    <button type="submit" class="btn btn--dark search-bar__button">
        Search
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M7 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10ZM14 14l-3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</form>
