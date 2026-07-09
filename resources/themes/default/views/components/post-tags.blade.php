@if ($post->terms->isNotEmpty())
    <div class="tag-row">
        @foreach ($post->terms as $term)
            @if ($url = $term->url())
                <a href="{{ $url }}" class="tag">{{ $term->name }}</a>
            @else
                <span class="tag">{{ $term->name }}</span>
            @endif
        @endforeach
    </div>
@endif
