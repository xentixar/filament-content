@php($context = $context ?? 'card')

<p class="post-meta">
    @if ($context === 'article')
        @if ($post->published_at)
            <time datetime="{{ $post->published_at->toDateString() }}">Published {{ $post->published_at->format('j F Y') }}</time>
            <span class="post-meta__sep" aria-hidden="true">·</span>
        @endif

        @if ($post->updated_at)
            <time datetime="{{ $post->updated_at->toDateString() }}">Updated {{ $post->updated_at->format('j F Y') }}</time>
            <span class="post-meta__sep" aria-hidden="true">·</span>
        @endif
    @elseif ($post->updated_at)
        <time datetime="{{ $post->updated_at->toDateString() }}">Updated {{ $post->updated_at->format('j F Y') }}</time>
        <span class="post-meta__sep" aria-hidden="true">·</span>
    @endif

    <span>{{ $post->readingTime() }} min</span>

    @if ($post->authorName())
        <span class="post-meta__sep" aria-hidden="true">·</span>
        <span>{{ $post->authorName() }}</span>
    @endif
</p>
