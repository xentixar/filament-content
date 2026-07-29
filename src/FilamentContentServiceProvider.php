<?php

namespace Xentixar\FilamentContent;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\Commands\InstallCommand;
use Xentixar\FilamentContent\ContentTypes\ContentTypeRegistry;
use Xentixar\FilamentContent\Localization\LocaleManager;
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
        $this->registerThemePublishPaths();
        $this->registerMigrationPublishPaths();

        $this->app->make(ModuleManager::class)->bootEnabledModules();
    }

    protected function registerMigrationPublishPaths(): void
    {
        $migrations = glob(dirname(__DIR__).'/database/migrations/*.stub') ?: [];

        if ($migrations === []) {
            return;
        }

        sort($migrations);

        $publish = [];
        $baseTimestamp = now();

        foreach ($migrations as $i => $path) {
            $basename = str_replace('.php.stub', '.php', basename($path));
            $publish[$path] = $this->migrationPublishPath(
                $basename,
                $baseTimestamp->copy()->addSeconds($i)->format('Y_m_d_His'),
            );
        }

        $this->publishes($publish, 'filament-content-migrations');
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
