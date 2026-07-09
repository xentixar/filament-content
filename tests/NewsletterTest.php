<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\Enums\NewsletterStatus;
use Xentixar\FilamentContent\Models\NewsletterSubscriber;

class NewsletterTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.frontend', true);
        $app['config']->set('filament-content.modules.newsletter', true);
    }

    public function test_visitor_can_subscribe_to_newsletter(): void
    {
        $this->from(route('filament-content.blog.index'))
            ->post(route('filament-content.newsletter.subscribe'), [
                'email' => 'Reader@Example.com',
            ])
            ->assertRedirect(route('filament-content.blog.index').'#newsletter')
            ->assertSessionHas('newsletter_status', 'subscribed');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
            'status' => NewsletterStatus::Subscribed->value,
        ]);
    }

    public function test_duplicate_subscription_returns_already_subscribed_message(): void
    {
        NewsletterSubscriber::query()->create([
            'email' => 'reader@example.com',
            'status' => NewsletterStatus::Subscribed,
            'subscribed_at' => now()->subDay(),
            'unsubscribe_token' => '11111111-1111-1111-1111-111111111111',
        ]);

        $this->from(route('filament-content.blog.index'))
            ->post(route('filament-content.newsletter.subscribe'), [
                'email' => 'reader@example.com',
            ])
            ->assertSessionHas('newsletter_status', 'already_subscribed');

        $this->assertDatabaseCount('newsletter_subscribers', 1);
    }

    public function test_unsubscribed_visitor_can_resubscribe(): void
    {
        $subscriber = NewsletterSubscriber::query()->create([
            'email' => 'reader@example.com',
            'status' => NewsletterStatus::Unsubscribed,
            'subscribed_at' => now()->subMonth(),
            'unsubscribed_at' => now()->subWeek(),
            'unsubscribe_token' => '22222222-2222-2222-2222-222222222222',
        ]);

        $this->post(route('filament-content.newsletter.subscribe'), [
            'email' => 'reader@example.com',
        ])->assertSessionHas('newsletter_status', 'subscribed');

        $subscriber->refresh();

        $this->assertSame(NewsletterStatus::Subscribed, $subscriber->status);
        $this->assertNull($subscriber->unsubscribed_at);
    }

    public function test_visitor_can_unsubscribe_with_token(): void
    {
        $subscriber = NewsletterSubscriber::query()->create([
            'email' => 'reader@example.com',
            'status' => NewsletterStatus::Subscribed,
            'subscribed_at' => now()->subDay(),
            'unsubscribe_token' => '33333333-3333-3333-3333-333333333333',
        ]);

        $this->get(route('filament-content.newsletter.unsubscribe', $subscriber->unsubscribe_token))
            ->assertRedirect(route('filament-content.blog.index'))
            ->assertSessionHas('newsletter_status', 'unsubscribed');

        $subscriber->refresh();

        $this->assertSame(NewsletterStatus::Unsubscribed, $subscriber->status);
        $this->assertNotNull($subscriber->unsubscribed_at);
    }

    public function test_newsletter_form_is_hidden_when_module_is_disabled(): void
    {
        config(['filament-content.modules.newsletter' => false]);

        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertDontSee('Sign up to our Newsletter');
    }
}
