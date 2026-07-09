@php
    $featured = $featured ?? ($posts->currentPage() === 1);
@endphp

@if ($posts->isEmpty())
    <div class="empty-state">
        <p class="empty-state__title">{{ $emptyTitle ?? 'Nothing here yet' }}</p>
        <p class="empty-state__text">{{ $emptyMessage ?? 'No posts published yet.' }}</p>
        <a href="{{ route('filament-content.blog.index') }}" class="btn btn--dark">Browse all articles</a>
    </div>
@else
    @if ($featured)
        @php $lead = $posts->first(); $rest = $posts->slice(1); @endphp

        <section class="section">
            <h2 class="section__label">Recent Post ({{ str_pad((string) $posts->total(), 2, '0', STR_PAD_LEFT) }})</h2>
            @include($fcTheme->component('post-featured'), ['post' => $lead])
        </section>

        @if ($rest->isNotEmpty())
            <section class="section">
                <h2 class="section__title">Weekly Most Read <span aria-hidden="true">🔥</span></h2>
                <div class="post-grid">
                    @foreach ($rest as $post)
                        @include($fcTheme->component('post-card'), ['post' => $post])
                    @endforeach
                </div>
            </section>
        @endif
    @else
        <div class="post-grid">
            @foreach ($posts as $post)
                @include($fcTheme->component('post-card'), ['post' => $post])
            @endforeach
        </div>
    @endif

    {{ $posts->links($fcTheme->component('pagination')) }}
@endif
