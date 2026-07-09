<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Localization\LocaleManager;
use Xentixar\FilamentContent\Models\ContentEntry;

class LocalizationTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.localization', true);
        $app['config']->set('filament-content.localization.locales', [
            'en' => 'English',
            'es' => 'Spanish',
        ]);
        $app['config']->set('filament-content.localization.default', 'en');
        $app['config']->set('app.locale', 'en');
    }

    public function test_for_locale_scope_includes_default_locale_and_null_locale_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'english-post',
            'title' => 'English Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'locale' => 'en',
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'legacy-post',
            'title' => 'Legacy Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'spanish-post',
            'title' => 'Spanish Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'locale' => 'es',
        ]);

        $slugs = ContentEntry::query()
            ->forLocale('en')
            ->pluck('slug')
            ->sort()
            ->values()
            ->all();

        $this->assertSame(['english-post', 'legacy-post'], $slugs);
    }

    public function test_frontend_blog_index_filters_by_app_locale(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'english-post',
            'title' => 'English Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'locale' => 'en',
            'data' => ['excerpt' => 'English excerpt.'],
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'spanish-post',
            'title' => 'Spanish Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'locale' => 'es',
            'data' => ['excerpt' => 'Spanish excerpt.'],
        ]);

        app()->setLocale('es');

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('Spanish Post')
            ->assertDontSee('English Post');
    }

    public function test_same_slug_can_exist_for_different_locales(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'locale' => 'en',
            'data' => ['body' => '<p>English body.</p>'],
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hola Mundo',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'locale' => 'es',
            'data' => ['body' => '<p>Spanish body.</p>'],
        ]);

        app()->setLocale('es');

        $this->get(route('filament-content.blog.show', 'hello-world'))
            ->assertOk()
            ->assertSee('Hola Mundo')
            ->assertSee('Spanish body.', false);
    }

    public function test_locale_manager_resolves_supported_locales(): void
    {
        $manager = app(LocaleManager::class);

        $this->assertSame('en', $manager->resolve('en'));
        $this->assertSame('en', $manager->resolve('fr'));
    }

    public function test_locale_scope_is_noop_when_module_disabled(): void
    {
        config()->set('filament-content.modules.localization', false);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'spanish-post',
            'title' => 'Spanish Post',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'locale' => 'es',
        ]);

        app()->setLocale('en');

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('Spanish Post');
    }
}
