<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\FilamentContentServiceProvider;
use Xentixar\FilamentContent\Themes\ThemeRegistry;

class ThemePublishingTest extends TestCase
{
    public function test_theme_registry_prefers_published_views(): void
    {
        $published = resource_path('views/vendor/filament-content/themes/default');
        $layout = $published.'/layouts';

        if (! is_dir($layout)) {
            mkdir($layout, 0777, true);
        }

        file_put_contents($layout.'/app.blade.php', '{{-- published theme --}}');

        $registry = app(ThemeRegistry::class);

        $this->assertSame($published, $registry->pathFor($registry->active()));
        $this->assertFileExists($registry->pathFor($registry->active()).'/layouts/app.blade.php');

        unlink($layout.'/app.blade.php');
        rmdir($layout);
        rmdir($published);
    }

    public function test_theme_views_are_publishable(): void
    {
        $provider = new \ReflectionClass(FilamentContentServiceProvider::class);
        $packageRoot = dirname($provider->getFileName(), 2);
        $defaultThemeViews = $packageRoot.'/resources/themes/default/views';

        $this->assertDirectoryExists($defaultThemeViews);
        $this->assertFileExists($defaultThemeViews.'/layouts/app.blade.php');
        $this->assertFileExists($defaultThemeViews.'/pages/blog/index.blade.php');
    }
}
