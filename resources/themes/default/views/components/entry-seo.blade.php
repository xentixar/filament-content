@if ($description = $post->metaDescription())
    <meta name="description" content="{{ $description }}">
@endif

<link rel="canonical" href="{{ $post->url() }}">

<meta property="og:title" content="{{ $post->metaTitle() }}">
<meta property="og:type" content="article">
<meta property="og:url" content="{{ $post->url() }}">

@if ($description)
    <meta property="og:description" content="{{ $description }}">
@endif

<script type="application/ld+json">
    {!! json_encode($post->structuredData(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
