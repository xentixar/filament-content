<?php

namespace Xentixar\FilamentContent;

use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\Commands\CreateMcpToken;
use Xentixar\FilamentContent\Commands\InstallCommand;
use Xentixar\FilamentContent\Commands\ListMcpTokens;
use Xentixar\FilamentContent\Commands\RevokeMcpToken;
use Xentixar\FilamentContent\ContentTypes\ContentTypeRegistry;
use Xentixar\FilamentContent\Localization\LocaleManager;
use Xentixar\FilamentContent\Mcp\TokenManager;
use Xentixar\FilamentContent\Modules\ModuleManager;
use Xentixar\FilamentContent\Search\SearchManager;
use Xentixar\FilamentContent\Taxonomies\TaxonomyRegistry;
use Xentixar\FilamentContent\Themes\ThemeAppearance;
use Xentixar\FilamentContent\Themes\ThemeRegistry;

class FilamentContentServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-content';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasRoutes(['web', 'api'])
            ->hasViews('filament-content')
            ->hasCommands([
                InstallCommand::class,
            ]);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(LocaleManager::class);
        $this->app->singleton(BlockRegistry::class);
        $this->app->singleton(ModuleManager::class);
        $this->app->singleton(ContentTypeRegistry::class);
        $this->app->singleton(TaxonomyRegistry::class);
        $this->app->singleton(ThemeRegistry::class);
        $this->app->singleton(ThemeAppearance::class);
        $this->app->singleton(SearchManager::class);
        $this->app->singleton(FilamentContentManager::class);
        $this->app->alias(FilamentContentManager::class, 'filament-content');
    }

    public function packageBooted(): void
    {
        $this->registerAssets();
        $this->registerThemePublishPaths();
        $this->registerMigrationPublishPaths();

        $this->app->make(ModuleManager::class)->bootEnabledModules();

        if ($this->app->runningInConsole() && TokenManager::enabled('cli')) {
            $this->commands([CreateMcpToken::class, ListMcpTokens::class, RevokeMcpToken::class]);
        }
    }

    // ponytail: explicit list instead of glob+sort — order satisfies foreign key dependencies.
    protected const MIGRATION_STUBS = [
        'create_content_authors_table',
        'create_content_entries_table',
        'create_content_comments_table',
        'create_content_entry_views_table',
        'create_content_revisions_table',
        'create_content_terms_table',
        'create_newsletter_subscribers_table',
    ];

    protected function registerAssets(): void
    {
        FilamentAsset::register([
            Js::make(
                'rich-editor-image-caption',
                __DIR__.'/../resources/dist/rich-editor/image-caption.js',
            )->loadedOnRequest(),
        ], 'xentixar/filament-content');
    }

    protected function registerMigrationPublishPaths(): void
    {
        $migrationsDir = dirname(__DIR__).'/database/migrations';
        $publish = [];
        $baseTimestamp = now();

        foreach (static::MIGRATION_STUBS as $i => $name) {
            $stubPath = "{$migrationsDir}/{$name}.php.stub";

            if (! file_exists($stubPath)) {
                continue;
            }

            $publish[$stubPath] = $this->migrationPublishPath(
                "{$name}.php",
                $baseTimestamp->copy()->addSeconds($i)->format('Y_m_d_His'),
            );
        }

        if ($publish !== []) {
            $this->publishes($publish, 'filament-content-migrations');
        }
    }

    protected function migrationPublishPath(string $basename, ?string $timestamp = null): string
    {
        $existing = glob(database_path('migrations/*_'.$basename)) ?: [];

        if ($existing !== []) {
            return $existing[0];
        }

        // Ensure each published migration gets a unique prefix even when published within the same second.
        return database_path('migrations/'.($timestamp ?? now()->format('Y_m_d_His')).'_'.$basename);
    }

    protected function registerThemePublishPaths(): void
    {
        $themesPath = dirname(__DIR__).'/resources/themes';

        foreach (glob($themesPath.'/*/views', GLOB_ONLYDIR) ?: [] as $viewsPath) {
            $name = basename(dirname($viewsPath));

            $this->publishes([
                $viewsPath => resource_path("views/vendor/filament-content/themes/{$name}"),
            ], 'filament-content-themes');
        }
    }
}
