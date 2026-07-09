<section class="archive-hero">
    <div class="container container--wide archive-hero__inner">
        @if (! empty($eyebrow))
            <p class="archive-hero__eyebrow">{{ $eyebrow }}</p>
        @endif

        <h1 class="archive-hero__title">{{ $title }}</h1>

        @if (! empty($subtitle))
            <p class="archive-hero__subtitle">{{ $subtitle }}</p>
        @endif

        @if (! empty($meta))
            <p class="archive-hero__meta">{{ $meta }}</p>
        @endif

        @isset($below)
            <div class="archive-hero__below">
                {!! $below !!}
            </div>
        @endisset
    </div>
</section>
