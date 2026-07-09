<?php

namespace Xentixar\FilamentContent\Tests;

class ApiWriteDisabledTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.api', true);
        $app['config']->set('filament-content.api.write', false);
    }

    public function test_write_routes_are_not_registered_when_disabled(): void
    {
        $user = User::query()->create([
            'name' => 'API User',
            'email' => 'api@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->postJson('/api/content/posts', [
                'title' => 'API Post',
                'status' => 'draft',
            ])
            ->assertMethodNotAllowed();
    }
}
