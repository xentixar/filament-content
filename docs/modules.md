# Modules

Filament Content is modular. Core content management (posts, categories, tags, admin resources) is always available. Everything else can be turned on or off.

Configure modules in `config/filament-content.php` or via environment variables.

## Core (always on)

These are not toggled - they are part of the base package:

- Content entries (blog posts)
- Categories and tags
- Filament admin resources
- Content revisions (configurable limit, but not a separate module flag)

## Frontend

```env
FILAMENT_CONTENT_FRONTEND=true
```

Serves public blog pages at your configured route prefix. Includes index, single post, and taxonomy archives.

Disable if you only need the admin panel or plan to use the API for a custom frontend.

## Themes

```env
FILAMENT_CONTENT_THEMES=true
```

Provides the theme system used by the frontend: layouts, pages, components, and the appearance switcher.

## Block builder

```env
FILAMENT_CONTENT_BLOCK_BUILDER=true
FILAMENT_CONTENT_EDITOR_DRIVER=block
```

Enables the block-based content editor with Heading, Paragraph, and Quote blocks. Requires `editor.driver` set to `block`.

## SEO

```env
FILAMENT_CONTENT_SEO=true
```

Adds per-post SEO fields in admin, meta tags on the frontend, JSON-LD structured data, and an XML sitemap.

| Feature | Config |
|---------|--------|
| Sitemap | `seo.sitemap` (default: true) |
| Sitemap URL | `seo.sitemap_path` (default: `sitemap.xml`) |

## Password protection

```env
FILAMENT_CONTENT_PASSWORD_PROTECTION=true
```

Lets you set a per-post password in admin. Visitors must unlock the post before reading content, and password-protected posts are excluded from search and the API show endpoint.

When disabled (the default), password fields are hidden and existing passwords are ignored.

## Search

```env
FILAMENT_CONTENT_SEARCH=true
FILAMENT_CONTENT_SEARCH_DRIVER=database
```

Adds a search page at `/{prefix}/search`. Drivers:

| Driver | Requirements |
|--------|--------------|
| `database` | None (default) - searches title and excerpt |
| `scout` | `laravel/scout` |
| `meilisearch` | Scout + Meilisearch |
| `algolia` | Scout + Algolia |

## Media

```env
FILAMENT_CONTENT_MEDIA=true
```

Adds a **Featured image** upload field to blog posts. Configure storage:

```env
FILAMENT_CONTENT_MEDIA_DISK=public
FILAMENT_CONTENT_MEDIA_DIRECTORY=content
```

Run `php artisan storage:link` for the public disk.

## API

```env
FILAMENT_CONTENT_API=true
```

Exposes a REST API for headless use. See [API](api.md).

To allow creating and updating posts via API:

```env
FILAMENT_CONTENT_API_WRITE=true
```

Write endpoints require authentication (`auth` middleware by default).

## MCP

Set `FILAMENT_CONTENT_MCP=true` to enable the optional authenticated MCP server. It exposes editorial tools for entries, categories, tags, authors, and enabled moderation collections. See [MCP setup](mcp.md) for dependencies, access grants, and client connections.

## Localization

```env
FILAMENT_CONTENT_LOCALIZATION=true
FILAMENT_CONTENT_DEFAULT_LOCALE=en
```

Adds a locale field to content entries. Slugs are unique per locale. Frontend and API filter content by locale.

Configure supported locales in `config/filament-content.php` → `localization.locales`.

## Comments

```env
FILAMENT_CONTENT_COMMENTS=true
```

Enables visitor comments on posts and a **Comments** admin resource for moderation.

| Setting | Default | Description |
|---------|---------|-------------|
| `comments.moderation` | `true` | New comments need approval |
| `comments.guest` | `true` | Non-logged-in visitors can comment |

Comments are submitted via `POST /{prefix}/{slug}/comments`.

## Newsletter

```env
FILAMENT_CONTENT_NEWSLETTER=true
```

Adds a newsletter signup form to the blog index and a **Newsletter Subscribers** admin resource.

| Route | Purpose |
|-------|---------|
| `POST /{prefix}/newsletter/subscribe` | Subscribe an email |
| `GET /{prefix}/newsletter/unsubscribe/{token}` | Unsubscribe via token link |

Subscribers are stored in the database. Email delivery (confirmations, campaigns) is not included - integrate with your preferred mailer or ESP as needed.

## Analytics

```env
FILAMENT_CONTENT_ANALYTICS=true
```

Tracks page views per post and shows a **Views** column in the admin post list.

Optional Google Analytics ID:

```env
FILAMENT_CONTENT_GOOGLE_ANALYTICS_ID=G-XXXXXXXXXX
```

## AI

```env
FILAMENT_CONTENT_AI=true
FILAMENT_CONTENT_AI_API_KEY=sk-...
```

Adds AI-assisted actions on the post edit screen:

- **Generate excerpt** - from post body
- **Generate SEO description** - requires SEO module

Configure the provider:

```env
FILAMENT_CONTENT_AI_BASE_URL=https://api.openai.com/v1
FILAMENT_CONTENT_AI_MODEL=gpt-4o-mini
FILAMENT_CONTENT_AI_TIMEOUT=30
```

Compatible with OpenAI-compatible APIs.

## Typical setups

### Simple blog (default)

```env
FILAMENT_CONTENT_FRONTEND=true
FILAMENT_CONTENT_SEO=true
```

### Blog with images and search

```env
FILAMENT_CONTENT_MEDIA=true
FILAMENT_CONTENT_SEARCH=true
```

### Headless CMS

```env
FILAMENT_CONTENT_FRONTEND=false
FILAMENT_CONTENT_API=true
FILAMENT_CONTENT_API_WRITE=true
```

### Full-featured site

```env
FILAMENT_CONTENT_MEDIA=true
FILAMENT_CONTENT_SEARCH=true
FILAMENT_CONTENT_COMMENTS=true
FILAMENT_CONTENT_NEWSLETTER=true
FILAMENT_CONTENT_ANALYTICS=true
FILAMENT_CONTENT_AI=true
```
