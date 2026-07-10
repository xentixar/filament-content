@php($context = $context ?? 'card')

<p class="post-meta">
    @if ($post->authorName())
        <span>{{ $post->authorName() }}</span>
    @endif

    @if ($context === 'article')
        @if ($post->published_at)
            <span class="post-meta__sep" aria-hidden="true">·</span>
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>
            <span class="post-meta__sep" aria-hidden="true">·</span>
        @endif

        @if ($post->updated_at)
            <time datetime="{{ $post->updated_at->toDateString() }}">{{ $post->updated_at->format('j F Y') }}</time>
            <span class="post-meta__sep" aria-hidden="true">·</span>
        @endif
    @elseif ($post->updated_at)
        <span class="post-meta__sep" aria-hidden="true">·</span>
        <time datetime="{{ $post->updated_at->toDateString() }}">{{ $post->updated_at->format('j F Y') }}</time>
        <span class="post-meta__sep" aria-hidden="true">·</span>
    @endif

    <span>{{ $post->readingTime() }} min</span>
</p>
