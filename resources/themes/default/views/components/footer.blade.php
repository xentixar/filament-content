<footer class="site-footer">
    <div class="container container--wide site-footer__grid">
        <div class="site-footer__brand">
            <a href="{{ route('filament-content.blog.index') }}" class="site-logo">{{ config('app.name') }}</a>
            <p class="site-footer__about">Stories, updates, and ideas from {{ config('app.name') }}.</p>
        </div>

        <div class="site-footer__links">
            <h2 class="site-footer__heading">Explore</h2>
            <ul>
                <li><a href="{{ route('filament-content.blog.index') }}">Blog</a></li>
                @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('search'))
                    <li><a href="{{ route('filament-content.blog.search') }}">Search</a></li>
                @endif
            </ul>
        </div>

        <div class="site-footer__links">
            <h2 class="site-footer__heading">Stay in touch</h2>
            <ul>
                @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('newsletter'))
                    <li><a href="{{ route('filament-content.blog.index') }}#newsletter">Newsletter</a></li>
                @endif
            </ul>
        </div>
    </div>

    <div class="container container--wide site-footer__bottom">
        <p>&copy; {{ now()->year }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</footer>
