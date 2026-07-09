# Frontend & themes

When the `frontend` module is enabled (default), Filament Content serves a public blog alongside your Filament admin panel.

## Public routes

Routes use the prefix from `config/filament-content.php` → `frontend.route_prefix` (default: `blog`).

| Page | Route | Route name |
|------|-------|------------|
| Blog index | `GET /blog` | `filament-content.blog.index` |
| Single post | `GET /blog/{slug}` | `filament-content.blog.show` |
| Category archive | `GET /blog/category/{slug}` | `filament-content.taxonomy.category` |
| Tag archive | `GET /blog/tag/{slug}` | `filament-content.taxonomy.tag` |
| Search | `GET /blog/search` | `filament-content.blog.search` |
| Unlock password post | `POST /blog/{slug}/unlock` | `filament-content.blog.unlock` |
| Sitemap | `GET /sitemap.xml` | `filament-content.sitemap` |

Change the prefix:

```env
FILAMENT_CONTENT_ROUTE_PREFIX=blogs
```

Additional routes when optional modules are enabled:

| Module | Route |
|--------|-------|
| Newsletter | `POST /blog/newsletter/subscribe` |
| Newsletter | `GET /blog/newsletter/unsubscribe/{token}` |
| Comments | `POST /blog/{slug}/comments` |
| Themes (appearance) | `POST /blog/theme/appearance` |

## Default theme

The **default** theme includes:

- Blog index with featured post, grid layout, and pagination
- Single post page with meta, taxonomy badges, and body
- Category and tag archive pages
- Search results page
- Password unlock form
- Newsletter signup band (when newsletter module is enabled)
- Header with search and optional light/dark mode switcher
- Multi-column footer

## Publishing theme views

Theme Blade files are published to your application so you can customize them:

```bash
php artisan vendor:publish --tag=filament-content-themes
```

Published views live at:

```
resources/views/vendor/filament-content/themes/default/
```

Edit layouts, pages, and components there. The package loads your published copies instead of the bundled originals.

### Theme structure

```
themes/default/
├── layouts/
│   └── app.blade.php          # Main HTML shell
├── pages/
│   └── blog/
│       ├── index.blade.php    # Blog home
│       ├── show.blade.php     # Single post
│       ├── search.blade.php   # Search results
│       ├── taxonomy.blade.php # Category/tag archives
│       └── password.blade.php # Password unlock form
└── components/
    ├── header.blade.php
    ├── footer.blade.php
    ├── post-card.blade.php
    ├── post-featured.blade.php
    ├── post-meta.blade.php
    ├── post-list.blade.php
    ├── newsletter.blade.php
    ├── search-form.blade.php
    ├── archive-hero.blade.php
    ├── page-seo.blade.php
    ├── entry-seo.blade.php
    └── theme-styles.blade.php
```

### Using theme components in views

Published views receive a `$fcTheme` variable. Include components like this:

```blade
@include($fcTheme->component('post-meta'), ['post' => $post])
```

Extend the layout:

```blade
@extends($fcTheme->layout('app'))
```

## Switching themes

Set the active theme in config:

```env
FILAMENT_CONTENT_THEME=default
```

Register additional theme classes under `themes` in config and implement the `Theme` contract. See [Customization](customization.md#themes).

## Appearance (light / dark)

The default theme supports a visitor-facing appearance switcher:

```env
FILAMENT_CONTENT_THEME_APPEARANCE=system   # light, dark, or system
FILAMENT_CONTENT_THEME_SWITCHER=true       # show toggle in header
```

Visitors can override their preference; it is stored in the session.

## SEO on the frontend

- **Post pages** use `entry-seo` (title, description, Open Graph, JSON-LD)
- **Index, search, and archive pages** use `page-seo` with context-appropriate titles and descriptions
- **Sitemap** lists published posts when the SEO module and sitemap option are enabled

## Newsletter form

When the newsletter module is enabled, the blog index includes a signup form. Submissions are stored in the admin **Newsletter Subscribers** resource. The package does not send confirmation or notification emails by default.

## Disabling the frontend

To use Filament Content as admin-only (for example with a separate frontend or the API):

```env
FILAMENT_CONTENT_FRONTEND=false
```

Admin resources remain available; public blog routes are not registered.

## Next steps

- [Customization](customization.md) - build your own theme or override specific components
- [API](api.md) - serve content to a separate frontend
