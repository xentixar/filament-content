<section class="author-section" aria-label="About the author">
    <h2 class="author-section__heading">About the Subject Expert Reviewer</h2>

    <div class="author-section__card">
        <div class="author-section__avatar" aria-hidden="true">{{ $post->authorInitials() }}</div>

        <div class="author-section__details">
            <p class="author-section__name">{{ $post->authorName() }}</p>

            @if ($bio = $post->authorBio())
                <p class="author-section__bio">{{ $bio }}</p>
            @endif
        </div>
    </div>
</section>
