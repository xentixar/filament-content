<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\Enums\PublicationStatus;
use Xentixar\FilamentContent\Modules\ModuleManager;

class ModuleManagerTest extends TestCase
{
    public function test_it_boots_enabled_modules_from_config(): void
    {
        config()->set('filament-content.modules', [
            'frontend' => true,
            'seo' => false,
        ]);

        $manager = new ModuleManager;

        $this->assertTrue($manager->enabled('frontend'));
        $this->assertFalse($manager->enabled('seo'));
        $this->assertCount(1, $manager->enabledModules());
    }

    public function test_publication_status_visibility(): void
    {
        $this->assertTrue(PublicationStatus::Published->isPubliclyVisible());
        $this->assertFalse(PublicationStatus::Draft->isPubliclyVisible());
    }
}
