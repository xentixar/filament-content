<section class="comments" id="comments">
    <h2>Comments</h2>

    @if (session('comment_status'))
        <p class="muted">{{ session('comment_status') }}</p>
    @endif

    @forelse ($post->approvedComments as $comment)
        <article class="comment">
            <p class="post-feed__meta">
                {{ $comment->author_name }} · {{ $comment->created_at->format('F j, Y') }}
            </p>
            <p>{!! nl2br(e($comment->body)) !!}</p>
        </article>
    @empty
        <p class="muted">No comments yet.</p>
    @endforelse

    <form method="post" action="{{ route('filament-content.blog.comments.store', $post->slug) }}" class="comment-form">
        @csrf

        @guest
            @if (config('filament-content.comments.guest', true))
                <label>
                    Name
                    <input class="input" type="text" name="author_name" value="{{ old('author_name') }}" required maxlength="255">
                </label>
                @error('author_name')<p class="form-error">{{ $message }}</p>@enderror

                <label>
                    Email
                    <input class="input" type="email" name="author_email" value="{{ old('author_email') }}" required maxlength="255">
                </label>
                @error('author_email')<p class="form-error">{{ $message }}</p>@enderror
            @endif
        @endguest

        <label>
            Comment
            <textarea class="textarea" name="body" rows="4" required maxlength="5000">{{ old('body') }}</textarea>
        </label>
        @error('body')<p class="form-error">{{ $message }}</p>@enderror

        <button type="submit" class="button">Post comment</button>
    </form>
</section>
