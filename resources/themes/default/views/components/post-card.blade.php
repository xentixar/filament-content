<article class="post-card">
    @if (! $post->isPasswordProtected() && ($featuredImage = $post->featuredImageUrl()))
        <a href="{{ $post->url() }}" class="post-card__image" tabindex="-1" aria-hidden="true">
            <img src="{{ $featuredImage }}" alt="" loading="lazy">
        </a>
    @elseif (! $post->isPasswordProtected())
        <a href="{{ $post->url() }}" class="post-card__image post-card__image--placeholder" tabindex="-1" aria-hidden="true">
            <span>{{ Str::limit($post->title, 1, '') }}</span>
        </a>
    @endif

    <div class="post-card__body">
        @include($fcTheme->component('post-meta'), ['post' => $post, 'context' => 'card'])

        <h2 class="post-card__title">
            <a href="{{ $post->url() }}">{{ $post->title }}</a>
        </h2>

        @if ($post->isPasswordProtected())
            <p class="status-badge">Password protected</p>
        @elseif ($post->excerpt())
            <p class="post-card__excerpt">{{ $post->excerpt() }}</p>
        @endif

        @include($fcTheme->component('post-tags'), ['post' => $post])
    </div>
</article>
