<?php

namespace Xentixar\FilamentContent\Filament\Resources\NewsletterSubscribers\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Xentixar\FilamentContent\Enums\NewsletterStatus;
use Xentixar\FilamentContent\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use Xentixar\FilamentContent\Filament\StandardActions;

class ListNewsletterSubscribers extends ListRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StandardActions::create(CreateAction::make())
                ->mutateFormDataUsing(function (array $data): array {
                    $data['email'] = strtolower($data['email']);
                    $data['status'] = NewsletterStatus::Subscribed;
                    $data['subscribed_at'] = now();

                    return $data;
                }),
        ];
    }
}
