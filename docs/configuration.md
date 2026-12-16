# Configuration

Filament Content is configured through `config/filament-content.php`, published during installation. Most settings can also be set via environment variables.

After changing config, clear the config cache in production:

```bash
php artisan config:clear
```

## Modules

Enable or disable optional features under the `modules` key:

```php
'modules' => [
    'frontend' => env('FILAMENT_CONTENT_FRONTEND', true),
    'themes' => env('FILAMENT_CONTENT_THEMES', true),
    'block_builder' => env('FILAMENT_CONTENT_BLOCK_BUILDER', true),
    'seo' => env('FILAMENT_CONTENT_SEO', true),
    'search' => env('FILAMENT_CONTENT_SEARCH', false),
    'media' => env('FILAMENT_CONTENT_MEDIA', false),
    'api' => env('FILAMENT_CONTENT_API', false),
    'mcp' => env('FILAMENT_CONTENT_MCP', false),
    'localization' => env('FILAMENT_CONTENT_LOCALIZATION', false),
    'comments' => env('FILAMENT_CONTENT_COMMENTS', false),
    'analytics' => env('FILAMENT_CONTENT_ANALYTICS', false),
    'ai' => env('FILAMENT_CONTENT_AI', false),
    'newsletter' => env('FILAMENT_CONTENT_NEWSLETTER', false),
    'password_protection' => env('FILAMENT_CONTENT_PASSWORD_PROTECTION', false),
],
```

See [Modules](modules.md) for what each module does.

## Admin panel

```php
'admin' => [
    'navigation_group' => env('FILAMENT_CONTENT_ADMIN_NAVIGATION_GROUP', 'Filament Content'),
    'route_prefix' => env('FILAMENT_CONTENT_ADMIN_ROUTE_PREFIX', 'content'),
],
```

| Setting | Env variable | Default | Description |
|---------|--------------|---------|-------------|
| `navigation_group` | `FILAMENT_CONTENT_ADMIN_NAVIGATION_GROUP` | `Filament Content` | Sidebar group label in Filament |
| `route_prefix` | `FILAMENT_CONTENT_ADMIN_ROUTE_PREFIX` | `content` | URL segment after `/admin/` |

With the default prefix, blog posts are managed at `/admin/content/blog-posts`.

## Frontend routes

```php
'frontend' => [
    'route_prefix' => env('FILAMENT_CONTENT_ROUTE_PREFIX', 'blog'),
    'middleware' => ['web'],
],
```

| Setting | Env variable | Default | Description |
|---------|--------------|---------|-------------|
| `route_prefix` | `FILAMENT_CONTENT_ROUTE_PREFIX` | `blog` | URL prefix for public blog pages |
| `middleware` | - | `web` | Middleware applied to frontend routes |

Example: with `FILAMENT_CONTENT_ROUTE_PREFIX=blogs`, your blog index is at `/blogs`.

## Theme

```php
'theme' => env('FILAMENT_CONTENT_THEME', 'default'),

'appearance' => [
    'default' => env('FILAMENT_CONTENT_THEME_APPEARANCE', 'system'),
    'switcher' => env('FILAMENT_CONTENT_THEME_SWITCHER', true),
],
```

| Setting | Env variable | Default | Description |
|---------|--------------|---------|-------------|
| `theme` | `FILAMENT_CONTENT_THEME` | `default` | Active theme name |
| `appearance.default` | `FILAMENT_CONTENT_THEME_APPEARANCE` | `system` | Light/dark default: `light`, `dark`, or `system` |
| `appearance.switcher` | `FILAMENT_CONTENT_THEME_SWITCHER` | `true` | Show light/dark toggle in the header |

## SEO

```php
'seo' => [
    'sitemap' => env('FILAMENT_CONTENT_SEO_SITEMAP', true),
    'sitemap_path' => env('FILAMENT_CONTENT_SEO_SITEMAP_PATH', 'sitemap.xml'),
],
```

When enabled, a sitemap is served at the configured path (default: `/sitemap.xml`).

## API

```php
'api' => [
    'enabled' => env('FILAMENT_CONTENT_API', false),
    'prefix' => env('FILAMENT_CONTENT_API_PREFIX', 'api/content'),
    'middleware' => ['api'],
    'write' => env('FILAMENT_CONTENT_API_WRITE', false),
    'write_middleware' => ['auth'],
],
```

| Setting | Env variable | Default | Description |
|---------|--------------|---------|-------------|
| `enabled` | `FILAMENT_CONTENT_API` | `false` | Enable the REST API (also requires `modules.api`) |
| `prefix` | `FILAMENT_CONTENT_API_PREFIX` | `api/content` | API URL prefix |
| `write` | `FILAMENT_CONTENT_API_WRITE` | `false` | Allow creating, updating, and deleting posts via API |
| `write_middleware` | - | `auth` | Middleware for write endpoints |

See [API](api.md) for endpoint details.

## MCP

The MCP module has its own endpoint, authorization gates, and write setting. See [MCP setup](mcp.md) for configuration and authentication options.

## Search

```php
'search' => [
    'driver' => env('FILAMENT_CONTENT_SEARCH_DRIVER', 'database'),
],
```

Supported drivers: `database`, `scout`, `meilisearch`, `algolia`. Scout-based drivers require `laravel/scout` and the appropriate search engine.

## Media

```php
'media' => [
    'disk' => env('FILAMENT_CONTENT_MEDIA_DISK', 'public'),
    'directory' => env('FILAMENT_CONTENT_MEDIA_DIRECTORY', 'content'),
],
```

## Editor

```php
'editor' => [
    'driver' => env('FILAMENT_CONTENT_EDITOR_DRIVER', 'rich_text'),
],
```

| Driver | Description |
|--------|-------------|
| `rich_text` | Filament rich text editor (default) |
| `block` | Block builder (requires `block_builder` module) |
| `markdown` | Markdown editor |
| `html` | Raw HTML editor |

## Revisions

```php
'revisions' => [
    'enabled' => env('FILAMENT_CONTENT_REVISIONS', true),
    'limit' => env('FILAMENT_CONTENT_REVISION_LIMIT', 50),
],
```

When enabled, a snapshot of the entry is stored before each save. Older revisions beyond the limit are pruned.

## Localization

```php
'localization' => [
    'default' => env('FILAMENT_CONTENT_DEFAULT_LOCALE'),
    'locales' => [
        'en' => 'English',
        'es' => 'Spanish',
    ],
],
```

Enable the `localization` module to use locale-specific content and slugs.

## Comments

```php
'comments' => [
    'moderation' => env('FILAMENT_CONTENT_COMMENTS_MODERATION', true),
    'guest' => env('FILAMENT_CONTENT_COMMENTS_GUEST', true),
],
```

| Setting | Default | Description |
|---------|---------|-------------|
| `moderation` | `true` | New comments require approval before appearing publicly |
| `guest` | `true` | Allow comments from visitors who are not logged in |

## Analytics

```php
'analytics' => [
    'track_views' => env('FILAMENT_CONTENT_ANALYTICS_TRACK_VIEWS', true),
    'google_analytics_id' => env('FILAMENT_CONTENT_GOOGLE_ANALYTICS_ID'),
],
```

When enabled, post views are tracked and shown in the admin post list.

## AI

```php
'ai' => [
    'api_key' => env('FILAMENT_CONTENT_AI_API_KEY'),
    'base_url' => env('FILAMENT_CONTENT_AI_BASE_URL', 'https://api.openai.com/v1'),
    'model' => env('FILAMENT_CONTENT_AI_MODEL', 'gpt-4o-mini'),
    'timeout' => env('FILAMENT_CONTENT_AI_TIMEOUT', 30),
],
```

Enable the `ai` module and set an API key to unlock **Generate excerpt** and **Generate SEO description** actions on the post edit screen.

## Content types and taxonomies

Register classes in config:

```php
'content_types' => [
    Xentixar\FilamentContent\ContentTypes\BlogPost::class,
],

'taxonomies' => [
    Xentixar\FilamentContent\Taxonomies\Category::class,
    Xentixar\FilamentContent\Taxonomies\Tag::class,
],
```

See [Customization](customization.md) for registering your own types.

## Blocks

When using the block editor, register block classes under `blocks`:

```php
'blocks' => [
    Xentixar\FilamentContent\Blocks\HeadingBlock::class,
    Xentixar\FilamentContent\Blocks\ParagraphBlock::class,
    Xentixar\FilamentContent\Blocks\QuoteBlock::class,
],
```

Built-in blocks: **Heading**, **Paragraph**, and **Quote**.
