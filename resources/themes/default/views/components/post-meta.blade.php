<p class="post-meta">
    @if ($post->published_at)
        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>
        <span class="post-meta__sep" aria-hidden="true">·</span>
    @endif
    <span>{{ $post->readingTime() }} min</span>
</p>
