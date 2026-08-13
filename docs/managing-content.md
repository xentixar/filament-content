# Managing content

This guide covers creating and publishing blog posts, working with taxonomies, authors, SEO, and advanced publishing options.

## Blog posts

### Basic fields

| Field | Description |
|-------|-------------|
| **Title** | Post headline shown on the frontend and in admin |
| **Slug** | URL-friendly identifier (auto-generated from title on create) |
| **Excerpt** | Short summary shown on list pages and in search results |
| **Body** | Main content - rich text editor by default, or blocks when configured |

### Featured images

Enable the `media` module to add a **Featured image** field:

```env
FILAMENT_CONTENT_MEDIA=true
```

Run `php artisan storage:link` if you have not already. Images are stored on the configured disk (default: `public`).

## Publication status

Each post has one of these statuses:

| Status | Public visibility |
|--------|-------------------|
| **Draft** | Not visible on the frontend |
| **Pending Review** | Not visible on the frontend |
| **Scheduled** | Not visible until you set status to **Published** |
| **Published** | Visible when `published_at` is empty or in the past |
| **Archived** | Not visible on the frontend |
| **Private** | Not visible on the frontend |

To publish a post, set status to **Published** and set **Published at** to the desired date (or leave it empty to use the current time).

### Future publishing

Set **Published at** to a future date/time while keeping status **Published**. The post appears on the frontend once that datetime is reached.

**Scheduled at** is stored for your workflow and revisions but does not automatically change status or visibility on its own.

## Authors

When you create a post, your logged-in user account is saved as the author automatically. You do not pick an author account in the admin form.

On the public blog, the author name is resolved as follows:

1. If **Author display name** is set → that name is shown
2. Otherwise → your account name is shown

Use **Author display name** when you want a byline that differs from your login name (for example "Editorial Team" or a guest writer's name).

The author appears on post cards, the single post page, structured data (JSON-LD), and API responses.

## Categories and tags

### Categories

Categories are hierarchical - a category can have a parent. Use them for broad topic groupings (for example "Tutorials" → "Laravel").

Each category gets a public archive page at:

```
/{route_prefix}/category/{slug}
```

Default: `/blog/category/laravel`

### Tags

Tags are flat labels for cross-cutting topics. Each tag has an archive page at:

```
/{route_prefix}/tag/{slug}
```

Default: `/blog/tag/filament`

Assign categories and tags in the **Organization** section when editing a post.

## SEO

When the SEO module is enabled, each post has a collapsible **SEO** section:

| Field | Description |
|-------|-------------|
| **Meta title** | Browser tab and search result title. Falls back to the post title if empty. |
| **Meta description** | Search result description. Falls back to the excerpt if empty. |

The frontend also outputs:

- Open Graph tags for social sharing
- JSON-LD `BlogPosting` structured data
- A site-wide sitemap at `/sitemap.xml` (configurable)

Page-level SEO (blog index, search, taxonomy archives) uses sensible defaults based on your app name and the archive context.

## Password-protected posts

Requires the `password_protection` module:

```env
FILAMENT_CONTENT_PASSWORD_PROTECTION=true
```

Set a **Password** in the Publishing section to require visitors to enter it before reading the full post.

- Password-protected posts still appear in the blog index, but content and featured images are hidden until unlocked.
- On edit, use **Remove password protection** to clear an existing password without entering the old one.
- To change the password, enter a new value in the password field.
- When the module is disabled, password fields are hidden and existing passwords are ignored.

## Revisions

When revisions are enabled (default), a snapshot of the post is saved before each update. This lets you recover from accidental edits. The number of stored revisions per post is limited by `revisions.limit` in config (default: 50).

## Content editor modes

Set the editor driver in config or via env:

```env
FILAMENT_CONTENT_EDITOR_DRIVER=rich_text
```

| Mode | How to enable |
|------|---------------|
| Rich text | `FILAMENT_CONTENT_EDITOR_DRIVER=rich_text` (default) |
| Block builder | `FILAMENT_CONTENT_EDITOR_DRIVER=block` and `FILAMENT_CONTENT_BLOCK_BUILDER=true` |
| Markdown | `FILAMENT_CONTENT_EDITOR_DRIVER=markdown` |
| HTML | `FILAMENT_CONTENT_EDITOR_DRIVER=html` |

### Block builder

When using blocks, the body is built from reusable sections:

- **Heading** - H2, H3, or H4
- **Paragraph** - text content
- **Quote** - blockquote with optional attribution

Add, reorder, and remove blocks in the **Content blocks** field.

## Soft deletes

Deleted posts are soft-deleted and can be restored from the admin list using the trashed records filter.

## Next steps

- [Frontend & themes](frontend-and-themes.md) - how published content appears to visitors
- [Modules](modules.md) - comments, newsletter, analytics, and more
