@if ($description = $post->metaDescription())
    <meta name="description" content="{{ $description }}">
@endif

<link rel="canonical" href="{{ $post->url() }}">

<meta property="og:title" content="{{ $post->metaTitle() }}">
<meta property="og:type" content="article">
<meta property="og:url" content="{{ $post->url() }}">
<meta property="og:site_name" content="{{ config('app.name') }}">

@if ($description)
    <meta property="og:description" content="{{ $description }}">
@endif

@if ($featuredImage = $post->featuredImageUrl())
    <meta property="og:image" content="{{ $featuredImage }}">
    <meta property="og:image:alt" content="{{ $post->metaTitle() }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $post->metaTitle() }}">
    <meta name="twitter:image" content="{{ $featuredImage }}">

    @if ($description)
        <meta name="twitter:description" content="{{ $description }}">
    @endif
@endif

<script type="application/ld+json">
        {!! \Illuminate\Support\Js::encode($post->structuredData(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
