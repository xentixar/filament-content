<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\Themes\ThemeAppearance;

class ThemeTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.frontend', true);
        $app['config']->set('filament-content.modules.themes', true);
        $app['config']->set('filament-content.appearance.switcher', true);
    }

    public function test_theme_switcher_is_rendered_on_blog_index(): void
    {
        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('data-theme-switcher', false)
            ->assertSee('theme-pill', false);
    }

    public function test_appearance_preference_can_be_updated(): void
    {
        $this->from(route('filament-content.blog.index'))
            ->post(route('filament-content.blog.theme.appearance'), [
                'appearance' => 'dark',
            ])
            ->assertRedirect(route('filament-content.blog.index'));

        $this->assertSame('dark', app(ThemeAppearance::class)->preference());
    }
}
