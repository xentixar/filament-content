# Filament Content

A modular, extensible content management plugin for the Filament ecosystem.

## Status

Early development. This package provides the foundational architecture; features from the proposal are being implemented incrementally.

## Installation

```bash
composer require xentixar/filament-content
php artisan filament-content:install
php artisan migrate
```

Register the plugin in your Filament panel provider:

```php
use Xentixar\FilamentContent\FilamentContentPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            FilamentContentPlugin::make(),
        ]);
}
```

## Architecture

```
src/
├── Contracts/          # Extension points (ContentType, Taxonomy, Module, Theme, drivers)
├── ContentTypes/       # Content type registry and base classes
├── Taxonomies/         # Taxonomy registry
├── Modules/            # Optional feature modules (frontend, seo, api, etc.)
├── Models/             # ContentEntry, Term, ContentRevision
├── Enums/              # PublicationStatus
└── FilamentContentPlugin.php
```

### Modules

Enable or disable optional features in `config/filament-content.php`:

| Module | Default | Description |
|--------|---------|-------------|
| `frontend` | on | Production-ready public frontend |
| `themes` | on | Theme system for layouts and components |
| `block_builder` | on | Block-based page builder |
| `seo` | on | Meta tags, sitemap, structured data |
| `search` | off | Pluggable search drivers |
| `media` | off | Media library integration |
| `api` | off | REST API / headless mode |
| `localization` | off | Multilingual content |
| `comments` | off | Comment system |
| `analytics` | off | Analytics integration |
| `ai` | off | AI-assisted content tools |

### Content Types

Register custom content types in config or at runtime:

```php
use Xentixar\FilamentContent\Facades\FilamentContent;

FilamentContent::contentTypes()->register(BlogPost::class);
```

A built-in `BlogPost` content type is registered by default. It provides:

- Filament admin resource at `/admin/blog-posts`
- Fields: title, slug, status, scheduling, excerpt, rich text body
- SEO section (when the `seo` module is enabled)
- Automatic `content_type` and `author_id` on create

Each content type implements `ContentType` and defines its own Filament form schema and table.

### Taxonomies

Flexible taxonomies (categories, tags, series, etc.) are registered similarly:

```php
FilamentContent::taxonomies()->register(Category::class);
```

## Development

This package is developed alongside the `core` test application via Composer path repository.

```bash
cd filament-content && composer install && vendor/bin/phpunit
```

## License

MIT
