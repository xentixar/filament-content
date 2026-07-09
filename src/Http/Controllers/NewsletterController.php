<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Xentixar\FilamentContent\Enums\NewsletterStatus;
use Xentixar\FilamentContent\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower($validated['email']);
        $subscriber = NewsletterSubscriber::query()->firstOrNew(['email' => $email]);

        if ($subscriber->exists && $subscriber->status === NewsletterStatus::Subscribed) {
            return $this->redirectBack('already_subscribed');
        }

        $subscriber->fill([
            'status' => NewsletterStatus::Subscribed,
            'subscribed_at' => now(),
            'unsubscribed_at' => null,
        ]);
        $subscriber->save();

        return $this->redirectBack('subscribed');
    }

    public function unsubscribe(string $token): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::query()
            ->where('unsubscribe_token', $token)
            ->firstOrFail();

        if ($subscriber->status !== NewsletterStatus::Unsubscribed) {
            $subscriber->update([
                'status' => NewsletterStatus::Unsubscribed,
                'unsubscribed_at' => now(),
            ]);
        }

        return redirect()
            ->route('filament-content.blog.index')
            ->with('newsletter_status', 'unsubscribed');
    }

    protected function redirectBack(string $status): RedirectResponse
    {
        return redirect()
            ->back()
            ->with('newsletter_status', $status)
            ->withFragment('newsletter');
    }
}
