<?php

namespace Xentixar\FilamentContent\Filament\Resources\NewsletterSubscribers;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Xentixar\FilamentContent\Enums\NewsletterStatus;
use Xentixar\FilamentContent\Filament\Resources\Concerns\UsesAdminPanelNavigation;
use Xentixar\FilamentContent\Filament\Resources\NewsletterSubscribers\Pages\ListNewsletterSubscribers;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\NewsletterSubscriber;

class NewsletterSubscriberResource extends Resource
{
    use UsesAdminPanelNavigation;

    protected static ?string $model = NewsletterSubscriber::class;

    protected static ?string $navigationLabel = 'Newsletter';

    protected static ?string $modelLabel = 'subscriber';

    protected static ?string $pluralModelLabel = 'subscribers';

    protected static ?int $navigationSort = 25;

    public static function getNavigationIcon(): string|\BackedEnum|Htmlable|null
    {
        return 'heroicon-o-envelope';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('subscribed_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('unsubscribed_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('subscribed_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(NewsletterStatus::cases())->mapWithKeys(
                        fn (NewsletterStatus $status) => [$status->value => $status->getLabel()],
                    )),
            ])
            ->recordActions([
                Action::make('unsubscribe')
                    ->label('Unsubscribe')
                    ->icon('heroicon-o-envelope-open')
                    ->visible(fn (NewsletterSubscriber $record): bool => $record->status === NewsletterStatus::Subscribed)
                    ->action(fn (NewsletterSubscriber $record) => $record->update([
                        'status' => NewsletterStatus::Unsubscribed,
                        'unsubscribed_at' => now(),
                    ])),
                Action::make('resubscribe')
                    ->label('Resubscribe')
                    ->icon('heroicon-o-envelope')
                    ->visible(fn (NewsletterSubscriber $record): bool => $record->status === NewsletterStatus::Unsubscribed)
                    ->action(fn (NewsletterSubscriber $record) => $record->update([
                        'status' => NewsletterStatus::Subscribed,
                        'subscribed_at' => now(),
                        'unsubscribed_at' => null,
                    ])),
                StandardActions::delete(DeleteAction::make()),
            ])
            ->toolbarActions([
                StandardActions::deleteBulk(DeleteBulkAction::make()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewsletterSubscribers::route('/'),
        ];
    }
}
