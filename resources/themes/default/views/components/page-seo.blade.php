@php
    $type = $type ?? 'website';
    $image = $image ?? null;
    $robots = $robots ?? null;
    $structuredData = $structuredData ?? null;
@endphp

@if ($description ?? null)
    <meta name="description" content="{{ $description }}">
@endif

@if ($robots)
    <meta name="robots" content="{{ $robots }}">
@endif

<link rel="canonical" href="{{ $url }}">

<meta property="og:title" content="{{ $title }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:site_name" content="{{ config('app.name') }}">

@if ($description ?? null)
    <meta property="og:description" content="{{ $description }}">
@endif

@if ($image)
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:alt" content="{{ $title }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ $image }}">
@else
    <meta name="twitter:card" content="summary">
@endif

<meta name="twitter:title" content="{{ $title }}">

@if ($description ?? null)
    <meta name="twitter:description" content="{{ $description }}">
@endif

@if ($structuredData)
    <script type="application/ld+json">
        {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endif
