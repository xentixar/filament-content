<header class="site-header">
    <div class="container container--wide site-header__inner">
        <a href="{{ route('filament-content.blog.index') }}" class="site-logo">{{ config('app.name') }}</a>

        <nav class="site-nav" aria-label="Main">
            <a href="{{ route('filament-content.blog.index') }}" @class(['is-active' => request()->routeIs('filament-content.blog.index')])>Blog</a>
            @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('search'))
                <a href="{{ route('filament-content.blog.search') }}" @class(['is-active' => request()->routeIs('filament-content.blog.search')])>Search</a>
            @endif
        </nav>

        <div class="site-header__actions">
            @include($fcTheme->component('theme-switcher'))
            @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('newsletter'))
                <a href="{{ route('filament-content.blog.index') }}#newsletter" class="btn btn--dark">
                    Subscribe
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @endif
        </div>
    </div>
</header>
