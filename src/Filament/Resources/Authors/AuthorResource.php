<?php

namespace Xentixar\FilamentContent\Filament\Resources\Authors;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Xentixar\FilamentContent\Filament\AdminPanel;
use Xentixar\FilamentContent\Filament\Resources\Authors\Pages\CreateAuthor;
use Xentixar\FilamentContent\Filament\Resources\Authors\Pages\EditAuthor;
use Xentixar\FilamentContent\Filament\Resources\Authors\Pages\ListAuthors;
use Xentixar\FilamentContent\Filament\Resources\Concerns\UsesAdminPanelNavigation;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\Author;

class AuthorResource extends Resource
{
    use UsesAdminPanelNavigation;

    protected static ?string $model = Author::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Authors';

    protected static ?int $navigationSort = 15;

    public static function getNavigationIcon(): string|\BackedEnum|Htmlable|null
    {
        return 'heroicon-o-user-circle';
    }

    public static function getNavigationGroup(): ?string
    {
        return AdminPanel::navigationGroup();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            Textarea::make('bio')
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('entries_count')
                    ->counts('entries')
                    ->label('Posts')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->recordActions([
                StandardActions::edit(EditAction::make()),
                StandardActions::delete(DeleteAction::make()),
            ])
            ->toolbarActions([
                StandardActions::deleteBulk(DeleteBulkAction::make()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuthors::route('/'),
            'create' => CreateAuthor::route('/create'),
            'edit' => EditAuthor::route('/{record}/edit'),
        ];
    }
}
