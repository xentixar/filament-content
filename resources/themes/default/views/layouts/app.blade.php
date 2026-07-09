<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @stack('meta')
    <style>
        :root {
            color-scheme: light dark;
            --text: #111827;
            --muted: #6b7280;
            --border: #e5e7eb;
            --surface: #ffffff;
            --accent: #2563eb;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --text: #f9fafb;
                --muted: #9ca3af;
                --border: #374151;
                --surface: #111827;
                --accent: #60a5fa;
            }
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, sans-serif;
            line-height: 1.6;
            color: var(--text);
            background: var(--surface);
        }

        a { color: var(--accent); text-decoration: none; }
        a:hover { text-decoration: underline; }

        .container {
            width: min(100% - 2rem, 48rem);
            margin-inline: auto;
            padding-block: 2rem;
        }

        .site-header {
            border-bottom: 1px solid var(--border);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
        }

        .site-title {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .site-title a { color: inherit; text-decoration: none; }

        .muted { color: var(--muted); }

        .post-list { list-style: none; padding: 0; margin: 0; }

        .post-list li {
            padding-block: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .post-card {
            display: grid;
            gap: 1rem;
        }

        @media (min-width: 40rem) {
            .post-card:has(.post-card-image) {
                grid-template-columns: 12rem minmax(0, 1fr);
                align-items: start;
            }
        }

        .post-card-image {
            display: block;
            overflow: hidden;
            border-radius: 0.5rem;
            border: 1px solid var(--border);
            aspect-ratio: 16 / 10;
        }

        .post-card-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .post-card-body {
            min-width: 0;
        }

        .featured-image {
            margin: 0 0 1.5rem;
            overflow: hidden;
            border-radius: 0.5rem;
            border: 1px solid var(--border);
        }

        .featured-image img {
            display: block;
            width: 100%;
            height: auto;
        }

        .post-list h2 {
            margin: 0 0 0.5rem;
            font-size: 1.25rem;
        }

        .post-meta {
            font-size: 0.875rem;
            color: var(--muted);
            margin-bottom: 0.75rem;
        }

        .post-body :first-child { margin-top: 0; }
        .post-body :last-child { margin-bottom: 0; }

        .badge {
            display: inline-block;
            font-size: 0.75rem;
            padding: 0.125rem 0.5rem;
            border-radius: 9999px;
            border: 1px solid var(--border);
            margin-right: 0.25rem;
        }

        a.badge {
            color: inherit;
            text-decoration: none;
        }

        a.badge:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .pagination {
            display: flex;
            gap: 0.5rem;
            list-style: none;
            padding: 0;
            margin-top: 2rem;
        }

        .comments {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }

        .comments h2 {
            margin-top: 0;
        }

        .comment {
            padding-block: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .comment-notice {
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            border: 1px solid var(--border);
            background: color-mix(in srgb, var(--accent) 8%, transparent);
        }

        .comment-form {
            display: grid;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .comment-form label {
            display: grid;
            gap: 0.375rem;
            font-size: 0.875rem;
        }

        .comment-form input,
        .comment-form textarea,
        .comment-form button {
            font: inherit;
        }

        .comment-form input,
        .comment-form textarea {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--border);
            border-radius: 0.375rem;
            background: var(--surface);
            color: var(--text);
        }

        .comment-form button {
            justify-self: start;
            padding: 0.5rem 1rem;
            border: 0;
            border-radius: 0.375rem;
            background: var(--accent);
            color: #fff;
            cursor: pointer;
        }

        .form-error {
            margin: 0;
            font-size: 0.875rem;
            color: #dc2626;
        }
    </style>
    @stack('styles')
    @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('analytics'))
        @include('filament-content-themes.default::components.analytics-scripts')
    @endif
</head>
<body>
    <div class="container">
        <header class="site-header">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;">
                <h1 class="site-title">
                    <a href="{{ route('filament-content.blog.index') }}">{{ config('app.name') }}</a>
                </h1>

                @if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('search'))
                    <form method="get" action="{{ route('filament-content.blog.search') }}" style="display: flex; gap: 0.5rem;">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Search..."
                            aria-label="Search"
                            style="padding: 0.375rem 0.75rem; border: 1px solid var(--border); border-radius: 0.375rem; background: var(--surface); color: var(--text);"
                        >
                    </form>
                @endif
            </div>
        </header>

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
