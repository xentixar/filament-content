# Installation

This guide walks you through adding Filament Content to a Laravel application that already has [Filament](https://filamentphp.com) installed.

## Requirements

- PHP 8.3, 8.4, or 8.5
- Laravel 11, 12, or 13
- Filament 4 or 5
- A configured Filament admin panel

## Install the package

```bash
composer require xentixar/filament-content
```

## Run the installer

The installer publishes the config file, database migrations, and theme views:

```bash
php artisan filament-content:install
```

To overwrite previously published files:

```bash
php artisan filament-content:install --force
```

## Run migrations

```bash
php artisan migrate
```

This creates tables for content entries, taxonomies, revisions, and any enabled optional modules (for example, newsletter subscribers when that module is turned on later).

## Register the Filament plugin

Add the plugin to your Filament panel provider (usually `app/Providers/Filament/AdminPanelProvider.php`):

```php
use Filament\Panel;
use Xentixar\FilamentContent\FilamentContentPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            FilamentContentPlugin::make(),
        ]);
}
```

## Storage (when using media)

If you enable the `media` module for featured image uploads, link your public storage disk:

```bash
php artisan storage:link
```

Uploaded images are stored on the disk configured in `config/filament-content.php` under `media.disk` (default: `public`).

## Verify the installation

1. Log in to your Filament admin panel.
2. Open the **Filament Content** navigation group.
3. You should see **Blog Posts**, **Categories**, and **Tags**.
4. With the frontend module enabled (default), visit `/blog` on your site to see the public blog index.

## Updating the package

After upgrading the package, republish the config if new options were added:

```bash
php artisan vendor:publish --tag=filament-content-config --force
php artisan config:clear
```

If new migrations were added:

```bash
php artisan vendor:publish --tag=filament-content-migrations
php artisan migrate
```

## Next steps

- [Configuration](configuration.md) - set your route prefix, enable modules, and tune behavior
- [Managing content](managing-content.md) - create your first blog post
