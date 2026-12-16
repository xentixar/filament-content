# Filament Content

[![Tests](https://github.com/xentixar/filament-content/actions/workflows/tests.yml/badge.svg)](https://github.com/xentixar/filament-content/actions/workflows/tests.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

A modular content management plugin for [Filament](https://filamentphp.com) and Laravel. Manage blog posts, categories, tags, and more from your admin panel, with an optional public frontend, SEO tools, and a headless API.

## Features

- **Blog posts** - rich text or block-based editor, excerpts, featured images, scheduling, password protection, and revisions
- **Taxonomies** - categories (hierarchical) and tags out of the box
- **Public frontend** - ready-made blog theme with index, single post, search, and taxonomy archives
- **SEO** - per-post meta tags, Open Graph, JSON-LD structured data, and sitemap
- **Modular** - enable only what you need: comments, newsletter, analytics, API, localization, AI, search, and media
- **Customizable** - publish and override themes, register your own content types and taxonomies

## Requirements

- PHP 8.3, 8.4, or 8.5
- Laravel 11, 12, or 13
- Filament 4 or 5

## Quick start

```bash
composer require xentixar/filament-content
php artisan filament-content:install
php artisan migrate
```

Register the plugin in your Filament panel provider:

```php
use Filament\Panel;
use Xentixar\FilamentContent\FilamentContentPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            FilamentContentPlugin::make(),
        ]);
}
```

Visit your Filament admin panel. Content resources appear under the **Filament Content** navigation group (default URL prefix: `/admin/content/blog-posts`).

With the frontend module enabled (default), your blog is available at `/blog` (configurable).

## Documentation

Full user documentation lives in the [`docs/`](docs/) directory:

| Guide | Description |
|-------|-------------|
| [Installation](docs/installation.md) | Setup, migrations, storage, and first steps |
| [Configuration](docs/configuration.md) | Environment variables and config reference |
| [Admin panel](docs/admin-panel.md) | Navigation, resources, and admin workflow |
| [Managing content](docs/managing-content.md) | Posts, statuses, authors, SEO, passwords, and revisions |
| [Frontend & themes](docs/frontend-and-themes.md) | Public routes, theme publishing, and customization |
| [Modules](docs/modules.md) | Optional features: search, API, comments, newsletter, and more |
| [API](docs/api.md) | Headless content API |
| [MCP](docs/mcp.md) | Manage content from Codex, Claude, and other MCP clients |
| [Customization](docs/customization.md) | Custom content types, taxonomies, blocks, and themes |

## Default modules

| Module | Default | What it does |
|--------|---------|--------------|
| `frontend` | on | Public blog routes and pages |
| `themes` | on | Theme system for layouts and components |
| `block_builder` | on | Block-based page builder (when editor driver is `block`) |
| `seo` | on | Meta tags, structured data, sitemap |
| `search` | off | Site search (database driver by default) |
| `media` | off | Featured image uploads |
| `api` | off | REST API for headless use |
| `mcp` | off | Authenticated MCP server for editorial tools |
| `localization` | off | Multilingual content |
| `comments` | off | Visitor comments with moderation |
| `newsletter` | off | Email subscription form and subscriber management |
| `analytics` | off | Page view tracking |
| `ai` | off | AI-assisted excerpt and SEO description generation |

Enable modules in `config/filament-content.php` or via environment variables. See [Modules](docs/modules.md) for details.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Bug reports and feature requests can be opened on [GitHub Issues](https://github.com/xentixar/filament-content/issues).

## License

MIT
