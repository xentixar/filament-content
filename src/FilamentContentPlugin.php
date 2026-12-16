<?php

namespace Xentixar\FilamentContent;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Filament\AdminPanel;
use Xentixar\FilamentContent\Filament\Pages\McpTokens;
use Xentixar\FilamentContent\Filament\Resources\Authors\AuthorResource;
use Xentixar\FilamentContent\Filament\Resources\Comments\CommentResource;
use Xentixar\FilamentContent\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use Xentixar\FilamentContent\Mcp\TokenManager;

class FilamentContentPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'filament-content';
    }

    public function register(Panel $panel): void
    {
        $panel->navigationGroups([
            AdminPanel::navigationGroup(),
        ]);

        $resources = [
            ...FilamentContent::contentTypes()->resources(),
            ...FilamentContent::taxonomies()->resources(),
            AuthorResource::class,
        ];

        if (FilamentContent::modules()->enabled('comments')) {
            $resources[] = CommentResource::class;
        }

        if (FilamentContent::modules()->enabled('newsletter')) {
            $resources[] = NewsletterSubscriberResource::class;
        }

        $panel->resources($resources);

        if (TokenManager::enabled('dashboard')) {
            $panel->pages([McpTokens::class]);
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
