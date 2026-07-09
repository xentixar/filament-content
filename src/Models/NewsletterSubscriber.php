<?php

namespace Xentixar\FilamentContent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Xentixar\FilamentContent\Enums\NewsletterStatus;

/**
 * @property int $id
 * @property string $email
 * @property NewsletterStatus $status
 * @property string $unsubscribe_token
 * @property Carbon|null $subscribed_at
 * @property Carbon|null $unsubscribed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email',
        'status',
        'unsubscribe_token',
        'subscribed_at',
        'unsubscribed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => NewsletterStatus::class,
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (NewsletterSubscriber $subscriber): void {
            if (blank($subscriber->unsubscribe_token)) {
                $subscriber->unsubscribe_token = (string) Str::uuid();
            }
        });
    }

    public function unsubscribeUrl(): string
    {
        return route('filament-content.newsletter.unsubscribe', $this->unsubscribe_token);
    }
}
