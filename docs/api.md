# API

The API module exposes published blog content as JSON for headless frontends, mobile apps, or integrations.

## Enable the API

```env
FILAMENT_CONTENT_API=true
```

Optionally allow write operations:

```env
FILAMENT_CONTENT_API_WRITE=true
```

Write endpoints require an authenticated user (`auth` middleware by default). Adjust `api.write_middleware` in config if you use Sanctum, Passport, or custom guards.

## Base URL

Default prefix: `api/content`

```env
FILAMENT_CONTENT_API_PREFIX=api/content
```

All endpoints below are relative to this prefix.

## Endpoints

### List posts

```
GET /api/content/posts
```

Returns a paginated list of published blog posts, newest first.

**Query parameters**

| Parameter | Description |
|-----------|-------------|
| `page` | Pagination page |
| `locale` | Filter by locale (when localization is enabled) |

**Example response** (single item in `data` array):

```json
{
  "data": [
    {
      "id": 1,
      "content_type": "blog_post",
      "slug": "hello-world",
      "title": "Hello World",
      "password_protected": false,
      "excerpt": "A short summary.",
      "seo": {
        "meta_title": null,
        "meta_description": null
      },
      "published_at": "2026-01-15T10:00:00+00:00",
      "updated_at": "2026-01-15T10:00:00+00:00",
      "url": "https://example.com/blog/hello-world",
      "author_name": "Jane Doe"
    }
  ],
  "links": { "...": "..." },
  "meta": { "...": "..." }
}
```

List responses omit the full `body` for performance. Request a single post for full content.

### Get a post

```
GET /api/content/posts/{slug}
```

Returns a single published post with full body content.

Password-protected posts return `403 Forbidden` when the password protection module is enabled.

**Query parameters**

| Parameter | Description |
|-----------|-------------|
| `locale` | Resolve post by locale (when localization is enabled) |

**Example response**

```json
{
  "data": {
    "id": 1,
    "slug": "hello-world",
    "title": "Hello World",
    "excerpt": "A short summary.",
    "body": "<p>Full HTML content.</p>",
    "author_name": "Jane Doe",
    "author": {
      "id": 1,
      "name": "Admin User"
    },
    "terms": [
      { "taxonomy": "category", "slug": "news", "name": "News" },
      { "taxonomy": "tag", "slug": "laravel", "name": "Laravel" }
    ],
    "url": "https://example.com/blog/hello-world"
  }
}
```

`author_name` is the resolved display name (custom author name or linked user name). The `author` object is included when the relationship is loaded.

### Search (when search module is enabled)

```
GET /api/content/search?q=laravel
```

Returns posts matching the search query.

### Create a post (write mode)

```
POST /api/content/posts
```

Requires authentication.

**Request body**

```json
{
  "title": "My Post",
  "slug": "my-post",
  "status": "published",
  "published_at": "2026-01-15T10:00:00+00:00",
  "data": {
    "excerpt": "Short summary.",
    "author_name": "Guest Author",
    "body": "<p>Post content.</p>"
  },
  "seo": {
    "meta_title": "Custom title",
    "meta_description": "Custom description."
  },
  "category_ids": [1, 2],
  "tag_ids": [3]
}
```

| Field | Required | Description |
|-------|----------|-------------|
| `title` | yes | Post title |
| `slug` | no | URL slug (auto-generated from title if omitted) |
| `status` | yes | `draft`, `pending_review`, `scheduled`, `published`, `archived`, or `private` |
| `data.excerpt` | no | Short summary |
| `data.author_name` | no | Custom author display name |
| `data.body` | no | HTML body (when not using blocks) |
| `seo.meta_title` | no | SEO title |
| `seo.meta_description` | no | SEO description |
| `published_at` | no | Publish datetime |
| `scheduled_at` | no | Schedule datetime |
| `password` | no | Password protection (when module enabled) |
| `category_ids` | no | Array of category term IDs |
| `tag_ids` | no | Array of tag term IDs |
| `locale` | no | Locale code (when localization is enabled) |

The authenticated user is set as `author_id` automatically.

### Update a post (write mode)

```
PUT /api/content/posts/{slug}
```

Same body fields as create. A revision snapshot is stored before update when revisions are enabled.

### Delete a post (write mode)

```
DELETE /api/content/posts/{slug}
```

Soft-deletes the post.

## Authentication

Read endpoints use the `api` middleware group (no auth required by default).

Write endpoints use `api.write_middleware` (default: `auth`). Ensure your API clients authenticate the same way your Laravel app expects (session, Sanctum token, etc.).

## Localization

When the localization module is enabled, pass `locale` as a query parameter on read endpoints or in the request body on write endpoints. Slugs are unique per locale.

## CORS

If your frontend runs on a different domain, configure Laravel CORS (`config/cors.php`) to allow requests to your API prefix.

## Next steps

- [Customization](customization.md) - register custom content types exposed through admin (API currently supports blog posts)
- [Modules](modules.md) - enable search and other API-related features
