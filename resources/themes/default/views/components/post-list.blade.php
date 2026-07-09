@if ($posts->isEmpty())
    <p class="muted">{{ $emptyMessage ?? 'No posts published yet.' }}</p>
@else
    <ul class="post-list">
        @foreach ($posts as $post)
            <li class="post-card">
                @if ($featuredImage = $post->featuredImageUrl())
                    <a href="{{ $post->url() }}" class="post-card-image" aria-hidden="true" tabindex="-1">
                        <img src="{{ $featuredImage }}" alt="" loading="lazy">
                    </a>
                @endif

                <div class="post-card-body">
                    <h2>
                        <a href="{{ $post->url() }}">{{ $post->title }}</a>
                    </h2>

                    @if ($post->published_at)
                        <p class="post-meta">
                            {{ $post->published_at->format('F j, Y') }}
                            @if ($post->author)
                                · {{ $post->author->name }}
                            @endif
                        </p>
                    @endif

                    @if ($post->isPasswordProtected())
                        <p class="muted">Password protected.</p>
                    @elseif ($post->excerpt())
                        <p>{{ $post->excerpt() }}</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>

    {{ $posts->links() }}
@endif
