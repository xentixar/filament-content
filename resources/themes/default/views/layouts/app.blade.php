<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $fcAppearance->preference() }}" data-theme="{{ $fcAppearance->resolved() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include($fcTheme->component('theme-init'))
    @stack('meta')
    @include($fcTheme->component('theme-styles'))
    @stack('styles')
    @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('analytics'))
        @include($fcTheme->component('analytics-scripts'))
    @endif
</head>
<body>
    @include($fcTheme->component('header'))

    <main>
        @yield('content')
    </main>

    @include($fcTheme->component('footer'))
</body>
</html>
