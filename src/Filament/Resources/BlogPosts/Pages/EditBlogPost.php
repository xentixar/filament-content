<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconEditFormActions;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ManagesContentEntry;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ProvidesAiActions;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\ContentRevision;

/** @extends EditRecord<ContentEntry> */
class EditBlogPost extends EditRecord
{
    use HasIconEditFormActions;
    use ManagesContentEntry;
    use ProvidesAiActions;

    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->aiHeaderActions(),
            $this->restoreRevisionAction(),
            StandardActions::delete(DeleteAction::make()),
            StandardActions::forceDelete(ForceDeleteAction::make()),
            StandardActions::restore(RestoreAction::make()),
        ];
    }

    protected function restoreRevisionAction(): Action
    {
        return Action::make('restoreRevision')
            ->label('Restore revision')
            ->icon('heroicon-o-clock')
            ->visible(fn (): bool => (bool) config('filament-content.revisions.enabled', true))
            ->form([
                Select::make('revision_id')
                    ->label('Revision')
                    ->required()
                    ->options(fn (): array => $this->contentEntry()
                        ->revisions()
                        ->latest()
                        ->get()
                        ->mapWithKeys(fn (ContentRevision $revision): array => [
                            $revision->id => $revision->created_at?->format('M j, Y g:i A').' — '.$revision->title,
                        ])
                        ->all()),
            ])
            ->action(function (array $data): void {
                $revision = ContentRevision::query()
                    ->whereKey($data['revision_id'])
                    ->where('content_entry_id', $this->contentEntry()->getKey())
                    ->firstOrFail();

                $this->contentEntry()->restoreFromRevision($revision);
                $this->fillForm();

                Notification::make()
                    ->success()
                    ->title('Revision restored')
                    ->send();
            });
    }

    protected function contentEntry(): ContentEntry
    {
        return $this->getRecord();
    }
}
