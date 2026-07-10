<article class="post-featured">
    @if (! $post->isPasswordProtected() && ($featuredImage = $post->featuredImageUrl()))
        <a href="{{ $post->url() }}" class="post-featured__image" tabindex="-1" aria-hidden="true">
            <img src="{{ $featuredImage }}" alt="" loading="lazy">
        </a>
    @endif

    <div class="post-featured__body">
        @include($fcTheme->component('post-meta'), ['post' => $post, 'context' => 'card'])

        <h2 class="post-featured__title">
            <a href="{{ $post->url() }}">{{ $post->title }}</a>
        </h2>

        @if ($post->isPasswordProtected())
            <p class="status-badge">Password protected</p>
        @elseif ($post->excerpt())
            <p class="post-featured__excerpt">{{ $post->excerpt() }}</p>
        @endif

        <div class="post-featured__footer">
            @include($fcTheme->component('post-tags'), ['post' => $post])

            <a href="{{ $post->url() }}" class="post-featured__arrow" aria-label="Read {{ $post->title }}">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</article>
