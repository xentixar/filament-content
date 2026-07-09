<?php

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
        'localization' => env('FILAMENT_CONTENT_LOCALIZATION', false),
        'comments' => env('FILAMENT_CONTENT_COMMENTS', false),
        'analytics' => env('FILAMENT_CONTENT_ANALYTICS', false),
        'ai' => env('FILAMENT_CONTENT_AI', false),
        'newsletter' => env('FILAMENT_CONTENT_NEWSLETTER', false),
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
        Xentixar\FilamentContent\ContentTypes\BlogPost::class,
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
        Xentixar\FilamentContent\Taxonomies\Category::class,
        Xentixar\FilamentContent\Taxonomies\Tag::class,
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
        Xentixar\FilamentContent\Themes\DefaultTheme::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Frontend
    |--------------------------------------------------------------------------
    */

    'frontend' => [
        'route_prefix' => env('FILAMENT_CONTENT_ROUTE_PREFIX', 'blog'),
        'middleware' => ['web'],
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
    */

    'media' => [
        'disk' => env('FILAMENT_CONTENT_MEDIA_DISK', 'public'),
        'directory' => env('FILAMENT_CONTENT_MEDIA_DIRECTORY', 'content'),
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
        Xentixar\FilamentContent\Blocks\HeadingBlock::class,
        Xentixar\FilamentContent\Blocks\ParagraphBlock::class,
        Xentixar\FilamentContent\Blocks\QuoteBlock::class,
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
