# Customization

This guide covers extending Filament Content in your Laravel application: custom themes, content types, taxonomies, and blocks.

## Themes

### Override the default theme

Publish theme views and edit them in your app:

```bash
php artisan vendor:publish --tag=filament-content-themes
```

Files are copied to `resources/views/vendor/filament-content/themes/default/`.

### Create a new theme

1. Publish the default theme as a starting point (or create views from scratch).
2. Create a theme class in your app:

```php
namespace App\FilamentContent\Themes;

use Xentixar\FilamentContent\Themes\BaseTheme;

class BrandTheme extends BaseTheme
{
    public static function name(): string
    {
        return 'brand';
    }
}
```

3. Place views at `resources/views/vendor/filament-content/themes/brand/`.
4. Register and activate:

```php
// config/filament-content.php
'themes' => [
    Xentixar\FilamentContent\Themes\DefaultTheme::class,
    App\FilamentContent\Themes\BrandTheme::class,
],

'theme' => 'brand',
```

Or via env:

```env
FILAMENT_CONTENT_THEME=brand
```

### Theme view paths

Your theme class resolves views from the `filament-content-themes.{name}` namespace:

| Method | Resolves to |
|--------|-------------|
| `$theme->layout('app')` | `filament-content-themes.brand::layouts.app` |
| `$theme->page('blog.index')` | `filament-content-themes.brand::pages.blog.index` |
| `$theme->component('post-card')` | `filament-content-themes.brand::components.post-card` |

Override `assets()` to register additional CSS or JS files.

## Content types

A content type defines a kind of content (for example blog posts) with its own admin form, table, and Filament resource.

### Register a content type

1. Create a class extending `BaseContentType`:

```php
namespace App\FilamentContent\ContentTypes;

use Xentixar\FilamentContent\ContentTypes\BaseContentType;
use App\Filament\Resources\Pages\PageResource;

class Page extends BaseContentType
{
    public static function slug(): string
    {
        return 'page';
    }

    public static function label(): string
    {
        return 'Page';
    }

    public static function resource(): string
    {
        return PageResource::class;
    }

    public static function navigationIcon(): string
    {
        return 'heroicon-o-document';
    }

    protected function contentFields(): array
    {
        return [
            // Your Filament form fields (statePath is 'data' via contentSections)
        ];
    }
}
```

2. Create a Filament resource extending `ContentEntryResource` (see the package's `BlogPostResource` for reference).

3. Register in config:

```php
'content_types' => [
    Xentixar\FilamentContent\ContentTypes\BlogPost::class,
    App\FilamentContent\ContentTypes\Page::class,
],
```

The new resource appears in the Filament Content navigation group automatically.

### Content type hooks

`BaseContentType` provides extension points:

| Method | Purpose |
|--------|---------|
| `contentFields()` | Main content form fields (stored in `data` JSON) |
| `publishingFields()` | Inherited - slug, status, author, dates, password (when `password_protection` is enabled) |
| `taxonomyFields()` | Inherited - category/tag selects |
| `seoSections()` | Inherited - SEO fields when module enabled |
| `table()` | Customize admin table columns |

## Taxonomies

Taxonomies classify content (categories, tags, custom groupings).

### Register a taxonomy

1. Create a class extending `BaseTaxonomy`:

```php
namespace App\FilamentContent\Taxonomies;

use Xentixar\FilamentContent\Taxonomies\BaseTaxonomy;
use App\Filament\Resources\Series\SeriesResource;

class Series extends BaseTaxonomy
{
    public static function slug(): string
    {
        return 'series';
    }

    public static function label(): string
    {
        return 'Series';
    }

    public static function hierarchical(): bool
    {
        return false;
    }

    public static function resource(): string
    {
        return SeriesResource::class;
    }

    public static function navigationIcon(): string
    {
        return 'heroicon-o-queue-list';
    }
}
```

2. Create a Filament resource extending `TermResource`.

3. Register in config:

```php
'taxonomies' => [
    Xentixar\FilamentContent\Taxonomies\Category::class,
    Xentixar\FilamentContent\Taxonomies\Tag::class,
    App\FilamentContent\Taxonomies\Series::class,
],
```

### Frontend archive routes

Built-in archive routes exist for `category` and `tag`. For custom taxonomies, add routes in your application or extend the frontend module to register `/{prefix}/{taxonomy}/{slug}` routes.

Terms expose a `url()` helper that resolves named routes like `filament-content.taxonomy.{slug}` when registered.

## Content blocks

When using the block editor (`FILAMENT_CONTENT_EDITOR_DRIVER=block`), register custom blocks:

```php
namespace App\FilamentContent\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\TextInput;
use Xentixar\FilamentContent\Contracts\ContentBlock;

class CalloutBlock implements ContentBlock
{
    public static function name(): string
    {
        return 'callout';
    }

    public static function label(): string
    {
        return 'Callout';
    }

    public function filamentBlock(): Block
    {
        return Block::make(static::name())
            ->schema([
                TextInput::make('content')->required(),
            ]);
    }

    public function render(array $data): string
    {
        return '<div class="callout">'.e($data['content'] ?? '').'</div>';
    }
}
```

Register in config:

```php
'blocks' => [
    Xentixar\FilamentContent\Blocks\HeadingBlock::class,
    Xentixar\FilamentContent\Blocks\ParagraphBlock::class,
    Xentixar\FilamentContent\Blocks\QuoteBlock::class,
    App\FilamentContent\Blocks\CalloutBlock::class,
],
```

## Runtime registration

Register types at boot time in a service provider instead of config:

```php
use Xentixar\FilamentContent\Facades\FilamentContent;

public function boot(): void
{
    FilamentContent::contentTypes()->register(\App\FilamentContent\ContentTypes\Page::class);
    FilamentContent::taxonomies()->register(\App\FilamentContent\Taxonomies\Series::class);
}
```

## Facade helpers

The `FilamentContent` facade exposes managers:

```php
FilamentContent::modules()->enabled('seo');     // Check module
FilamentContent::config('editor.driver');       // Read config
FilamentContent::locale()->current();           // Current locale
FilamentContent::blocks()->filamentBlocks();    // Block builder blocks
```

## Disabling bundled features

Remove classes from `content_types` or `taxonomies` in config to hide them from admin. Disable modules to turn off frontend routes, API, comments, and other optional behavior without removing core content tables.

## Next steps

- [Configuration](configuration.md) - all config keys and environment variables
- [Frontend & themes](frontend-and-themes.md) - public site customization
