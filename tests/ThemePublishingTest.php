<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\Themes\ThemeRegistry;

class ThemePublishingTest extends TestCase
{
    public function test_theme_registry_prefers_published_views(): void
    {
        $published = resource_path('views/vendor/filament-content/themes/default');

        if (! is_dir($published)) {
            mkdir($published, 0777, true);
        }

        file_put_contents($published.'/published-theme.txt', 'published');

        $registry = app(ThemeRegistry::class);

        $this->assertSame($published, $registry->pathFor($registry->active()));
        $this->assertFileExists($registry->pathFor($registry->active()).'/published-theme.txt');

        unlink($published.'/published-theme.txt');
    }

    public function test_theme_views_are_publishable(): void
    {
        $provider = new \ReflectionClass(\Xentixar\FilamentContent\FilamentContentServiceProvider::class);
        $packageRoot = dirname($provider->getFileName(), 2);
        $defaultThemeViews = $packageRoot.'/resources/themes/default/views';

        $this->assertDirectoryExists($defaultThemeViews);
        $this->assertFileExists($defaultThemeViews.'/layouts/app.blade.php');
        $this->assertFileExists($defaultThemeViews.'/pages/blog/index.blade.php');
    }
}
