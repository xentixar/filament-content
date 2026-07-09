<?php

namespace Xentixar\FilamentContent\Filament\Resources\Comments;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Xentixar\FilamentContent\Enums\CommentStatus;
use Xentixar\FilamentContent\Filament\Resources\Comments\Pages\ListComments;
use Xentixar\FilamentContent\Filament\Resources\Concerns\UsesAdminPanelNavigation;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\ContentComment;

class CommentResource extends Resource
{
    use UsesAdminPanelNavigation;

    protected static ?string $model = ContentComment::class;

    protected static ?int $navigationSort = 20;

    public static function getNavigationIcon(): string|\BackedEnum|Htmlable|null
    {
        return 'heroicon-o-chat-bubble-left-right';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('entry.title')
                    ->label('Post')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('author_name')
                    ->label('Author')
                    ->searchable(),
                TextColumn::make('body')
                    ->limit(80)
                    ->wrap(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(CommentStatus::cases())->mapWithKeys(
                        fn (CommentStatus $status) => [$status->value => $status->getLabel()],
                    )),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->visible(fn (ContentComment $record): bool => $record->status === CommentStatus::Pending)
                    ->action(fn (ContentComment $record) => $record->update(['status' => CommentStatus::Approved])),
                Action::make('spam')
                    ->label('Spam')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->visible(fn (ContentComment $record): bool => $record->status !== CommentStatus::Spam)
                    ->action(fn (ContentComment $record) => $record->update(['status' => CommentStatus::Spam])),
                StandardActions::delete(DeleteAction::make()),
            ])
            ->toolbarActions([
                StandardActions::deleteBulk(DeleteBulkAction::make()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListComments::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
