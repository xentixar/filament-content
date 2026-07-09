<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;
use Throwable;
use Xentixar\FilamentContent\Ai\AiClient;
use Xentixar\FilamentContent\Ai\ContentAssistant;
use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\Facades\FilamentContent;

trait ProvidesAiActions
{
    /** @return array<int, Action> */
    protected function aiHeaderActions(): array
    {
        if (! FilamentContent::modules()->enabled('ai') || ! app(AiClient::class)->configured()) {
            return [];
        }

        return [
            $this->generateExcerptAction(),
            $this->generateMetaDescriptionAction(),
        ];
    }

    protected function generateExcerptAction(): Action
    {
        return Action::make('generateExcerpt')
            ->label('Generate excerpt')
            ->icon('heroicon-o-sparkles')
            ->action(function (): void {
                try {
                    $state = $this->form->getState();
                    $body = $this->plainBodyFromFormState($state);

                    if ($body === '') {
                        Notification::make()
                            ->warning()
                            ->title('Add post body first')
                            ->send();

                        return;
                    }

                    $excerpt = app(ContentAssistant::class)->generateExcerpt(
                        (string) ($state['title'] ?? 'Untitled'),
                        $body,
                    );

                    $this->form->fill([
                        ...$state,
                        'data' => [
                            ...($state['data'] ?? []),
                            'excerpt' => $excerpt,
                        ],
                    ]);

                    Notification::make()
                        ->success()
                        ->title('Excerpt generated')
                        ->send();
                } catch (Throwable $exception) {
                    Notification::make()
                        ->danger()
                        ->title('Could not generate excerpt')
                        ->body(Str::limit($exception->getMessage(), 200))
                        ->send();
                }
            });
    }

    protected function generateMetaDescriptionAction(): Action
    {
        return Action::make('generateMetaDescription')
            ->label('Generate SEO description')
            ->icon('heroicon-o-sparkles')
            ->visible(fn (): bool => FilamentContent::modules()->enabled('seo'))
            ->action(function (): void {
                try {
                    $state = $this->form->getState();
                    $body = $this->plainBodyFromFormState($state);

                    if ($body === '') {
                        Notification::make()
                            ->warning()
                            ->title('Add post body first')
                            ->send();

                        return;
                    }

                    $description = app(ContentAssistant::class)->generateMetaDescription(
                        (string) ($state['title'] ?? 'Untitled'),
                        $body,
                    );

                    $this->form->fill([
                        ...$state,
                        'seo' => [
                            ...($state['seo'] ?? []),
                            'meta_description' => $description,
                        ],
                    ]);

                    Notification::make()
                        ->success()
                        ->title('SEO description generated')
                        ->send();
                } catch (Throwable $exception) {
                    Notification::make()
                        ->danger()
                        ->title('Could not generate SEO description')
                        ->body(Str::limit($exception->getMessage(), 200))
                        ->send();
                }
            });
    }

    /** @param  array<string, mixed>  $state */
    protected function plainBodyFromFormState(array $state): string
    {
        $data = $state['data'] ?? [];

        if (is_array($data['blocks'] ?? null) && $data['blocks'] !== []) {
            $html = app(BlockRegistry::class)->render($data['blocks']);
        } else {
            $html = (string) ($data['body'] ?? '');
        }

        return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
}
