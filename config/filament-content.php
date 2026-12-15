<?php

use Xentixar\FilamentContent\Blocks\HeadingBlock;
use Xentixar\FilamentContent\Blocks\ParagraphBlock;
use Xentixar\FilamentContent\Blocks\QuoteBlock;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;
use Xentixar\FilamentContent\Themes\DefaultTheme;

return [

    /*
    |--------------------------------------------------------------------------
    | Modules
    |--------------------------------------------------------------------------
    |
    | Enable or disable optional package modules. Core is always active.
    |
    */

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

    /*
    |--------------------------------------------------------------------------
    | Content Types
    |--------------------------------------------------------------------------
    |
    | Register content type classes. Each class must implement
    | Xentixar\FilamentContent\Contracts\ContentType.
    |
    */

    'content_types' => [
        BlogPost::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Taxonomies
    |--------------------------------------------------------------------------
    |
    | Register taxonomy classes. Each class must implement
    | Xentixar\FilamentContent\Contracts\Taxonomy.
    |
    */

    'taxonomies' => [
        Category::class,
        Tag::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */

    'admin' => [
        'navigation_group' => env('FILAMENT_CONTENT_ADMIN_NAVIGATION_GROUP', 'Filament Content'),
        'route_prefix' => env('FILAMENT_CONTENT_ADMIN_ROUTE_PREFIX', 'content'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    */

    'theme' => env('FILAMENT_CONTENT_THEME', 'default'),

    'appearance' => [
        'default' => env('FILAMENT_CONTENT_THEME_APPEARANCE', 'system'),
        'switcher' => env('FILAMENT_CONTENT_THEME_SWITCHER', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Themes
    |--------------------------------------------------------------------------
    |
    | Register theme classes. Each class must implement
    | Xentixar\FilamentContent\Contracts\Theme.
    |
    */

    'themes' => [
        DefaultTheme::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Frontend
    |--------------------------------------------------------------------------
    */

    'frontend' => [
        'route_prefix' => env('FILAMENT_CONTENT_ROUTE_PREFIX', 'blog'),
        'middleware' => ['web'],
        'toc' => [
            'enabled' => env('FILAMENT_CONTENT_TOC', true),
            'min_headings' => env('FILAMENT_CONTENT_TOC_MIN_HEADINGS', 2),
            'levels' => ['h2', 'h3', 'h4', 'h5', 'h6'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO
    |--------------------------------------------------------------------------
    */

    'seo' => [
        'sitemap' => env('FILAMENT_CONTENT_SEO_SITEMAP', true),
        'sitemap_path' => env('FILAMENT_CONTENT_SEO_SITEMAP_PATH', 'sitemap.xml'),
    ],

    /*
    |--------------------------------------------------------------------------
    | API
    |--------------------------------------------------------------------------
    */

    'api' => [
        'enabled' => env('FILAMENT_CONTENT_API', false),
        'prefix' => env('FILAMENT_CONTENT_API_PREFIX', 'api/content'),
        'middleware' => ['api'],
        'write' => env('FILAMENT_CONTENT_API_WRITE', false),
        'write_middleware' => ['auth'],
    ],

    'mcp' => [
        'path' => env('FILAMENT_CONTENT_MCP_PATH', 'mcp/content'),
        'guard' => env('FILAMENT_CONTENT_MCP_GUARD'),
        'middleware' => ['throttle:60,1'],
        'write' => env('FILAMENT_CONTENT_MCP_WRITE', false),
        'oauth' => env('FILAMENT_CONTENT_MCP_OAUTH', false),
        'authorization_server' => env('FILAMENT_CONTENT_MCP_AUTHORIZATION_SERVER'),
        'oauth_registration' => env('FILAMENT_CONTENT_MCP_OAUTH_REGISTRATION', false),
        'tokens' => [
            'dashboard' => env('FILAMENT_CONTENT_MCP_TOKEN_DASHBOARD', false),
            'cli' => env('FILAMENT_CONTENT_MCP_TOKEN_CLI', false),
            'default_expiration' => env('FILAMENT_CONTENT_MCP_TOKEN_EXPIRATION', '1m'),
            'allowed_expirations' => ['1m', '3m', '12m', 'never'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    |
    | Supported drivers: database, scout, meilisearch, algolia
    |
    */

    'search' => [
        'driver' => env('FILAMENT_CONTENT_SEARCH_DRIVER', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Media
    |--------------------------------------------------------------------------
    |
    | With preserve_filenames enabled, uploads keep a slug of their original
    | name (e.g. "My Photo.PNG" => "my-photo.png", "-2" suffix on collision).
    | Disable it to store random filenames instead.
    |
    */

    'media' => [
        'disk' => env('FILAMENT_CONTENT_MEDIA_DISK', 'public'),
        'directory' => env('FILAMENT_CONTENT_MEDIA_DIRECTORY', 'content'),
        'preserve_filenames' => env('FILAMENT_CONTENT_MEDIA_PRESERVE_FILENAMES', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Editor
    |--------------------------------------------------------------------------
    |
    | Supported drivers: markdown, rich_text, block, html
    |
    */

    'editor' => [
        'driver' => env('FILAMENT_CONTENT_EDITOR_DRIVER', 'rich_text'),
        'custom_text_colors' => env('FILAMENT_CONTENT_EDITOR_CUSTOM_TEXT_COLORS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Blocks
    |--------------------------------------------------------------------------
    |
    | Register content block classes for the block builder. Each class must
    | implement Xentixar\FilamentContent\Contracts\ContentBlock.
    |
    */

    'blocks' => [
        HeadingBlock::class,
        ParagraphBlock::class,
        QuoteBlock::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Revisions
    |--------------------------------------------------------------------------
    */

    'revisions' => [
        'enabled' => env('FILAMENT_CONTENT_REVISIONS', true),
        'limit' => env('FILAMENT_CONTENT_REVISION_LIMIT', 50),
    ],

    /*
    |--------------------------------------------------------------------------
    | Localization
    |--------------------------------------------------------------------------
    */

    'localization' => [
        'default' => env('FILAMENT_CONTENT_DEFAULT_LOCALE'),
        'locales' => [
            'en' => 'English',
            'es' => 'Spanish',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Comments
    |--------------------------------------------------------------------------
    */

    'comments' => [
        'moderation' => env('FILAMENT_CONTENT_COMMENTS_MODERATION', true),
        'guest' => env('FILAMENT_CONTENT_COMMENTS_GUEST', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Analytics
    |--------------------------------------------------------------------------
    */

    'analytics' => [
        'track_views' => env('FILAMENT_CONTENT_ANALYTICS_TRACK_VIEWS', true),
        'google_analytics_id' => env('FILAMENT_CONTENT_GOOGLE_ANALYTICS_ID'),
    ],

    /*
    |--------------------------------------------------------------------------
    | AI
    |--------------------------------------------------------------------------
    */

    'ai' => [
        'api_key' => env('FILAMENT_CONTENT_AI_API_KEY'),
        'base_url' => env('FILAMENT_CONTENT_AI_BASE_URL', 'https://api.openai.com/v1'),
        'model' => env('FILAMENT_CONTENT_AI_MODEL', 'gpt-4o-mini'),
        'timeout' => env('FILAMENT_CONTENT_AI_TIMEOUT', 30),
    ],

];
