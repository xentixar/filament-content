# Admin panel

Filament Content adds content management resources to your existing Filament admin panel. Everything is grouped under a dedicated navigation section so it stays separate from your other app resources.

## Navigation

By default, resources appear under the **Filament Content** group in the sidebar. Change the group label with:

```env
FILAMENT_CONTENT_ADMIN_NAVIGATION_GROUP="Content"
```

## Admin URLs

Resource URLs are prefixed to avoid collisions with your own Filament resources. Default prefix: `content`.

| Resource | Default URL |
|----------|-------------|
| Blog Posts | `/admin/content/blog-posts` |
| Categories | `/admin/content/categories` |
| Tags | `/admin/content/tags` |
| Comments | `/admin/content/comments` (when comments module is enabled) |
| Newsletter Subscribers | `/admin/content/newsletter-subscribers` (when newsletter module is enabled) |

Change the prefix:

```env
FILAMENT_CONTENT_ADMIN_ROUTE_PREFIX=content
```

If your Filament panel uses a different base path (for example `/dashboard` instead of `/admin`), the full URL becomes `/dashboard/content/blog-posts`.

## Resources overview

### Blog Posts

Create, edit, publish, and archive blog posts. The form is organized into sections:

- **Content** - excerpt, body (rich text or blocks), and featured image (when media is enabled)
- **Organization** - categories and tags
- **Publishing** - slug, status, author display name, publish/schedule dates, and password (when password protection is enabled)
- **SEO** - meta title and description (when SEO module is enabled)

### Categories

Hierarchical taxonomy for grouping posts. Categories support parent/child relationships and have their own archive pages on the frontend.

### Tags

Flat taxonomy for labeling posts. Tags have archive pages on the frontend.

### Comments

When the comments module is enabled, moderate visitor comments: approve, reject, or delete them from the admin panel.

### Newsletter Subscribers

When the newsletter module is enabled, view and manage email subscribers collected from the frontend signup form.

## Creating a blog post

1. Go to **Blog Posts** → **Create**.
2. Enter a **title**. The slug is generated automatically on create.
3. Write your **excerpt** and **body**.
4. Assign **categories** and **tags** if needed.
5. Set **status** to **Published** and optionally set **Published at**.
6. Save.

The post author is recorded automatically as the logged-in admin user. To show a different name on the public blog, set **Author display name** in the Publishing section. See [Managing content](managing-content.md#authors).

## Post list

The blog post table shows title, status, author, and publish date. Toggle optional columns (excerpt, categories, tags, view count) from the column visibility menu.

Use filters and search to find posts. Soft-deleted posts can be restored from the trash filter when applicable.

## AI actions

When the AI module is enabled and an API key is configured, the post edit screen includes header actions:

- **Generate excerpt** - creates an excerpt from the post body
- **Generate SEO description** - creates a meta description (requires SEO module)

## Permissions

Filament Content uses your existing Filament panel authentication. Access control beyond Filament's built-in auth (policies, roles) is your application's responsibility - configure Filament authorization as you would for any other resource.

## Next steps

- [Managing content](managing-content.md) - publication statuses, scheduling, passwords, SEO, and revisions
- [Frontend & themes](frontend-and-themes.md) - what visitors see on the public site
