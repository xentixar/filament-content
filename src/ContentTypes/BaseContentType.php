<?php

namespace Xentixar\FilamentContent\ContentTypes;

use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;
use Xentixar\FilamentContent\Contracts\ContentType;
use Xentixar\FilamentContent\Enums\PublicationStatus;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Models\ContentEntry;

abstract class BaseContentType implements ContentType
{
    public static function pluralLabel(): string
    {
        return static::label().'s';
    }

    public static function navigationIcon(): string|BackedEnum|Htmlable|null
    {
        return 'heroicon-o-document-text';
    }

    public static function navigationGroup(): ?string
    {
        return 'Content';
    }

    public static function navigationSort(): ?int
    {
        return null;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                $this->titleField(),
                Section::make('Content')
                    ->schema($this->contentFields())
                    ->statePath('data'),
                Section::make('Publishing')
                    ->columns(2)
                    ->schema($this->publishingFields()),
                ...$this->seoSections(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (PublicationStatus $state): string => $state->label()),
                TextColumn::make('author.name')
                    ->label('Author')
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(PublicationStatus::cases())->mapWithKeys(
                        fn (PublicationStatus $status) => [$status->value => $status->label()],
                    )),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    protected function titleField(): TextInput
    {
        return TextInput::make('title')
            ->required()
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateUpdated(function (?string $state, callable $set, string $operation): void {
                if ($operation !== 'create') {
                    return;
                }

                $set('slug', Str::slug($state ?? ''));
            });
    }

    /** @return array<int, \Filament\Schemas\Components\Component> */
    protected function publishingFields(): array
    {
        return [
            TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->columnSpanFull()
                ->unique(
                    table: ContentEntry::class,
                    column: 'slug',
                    ignoreRecord: true,
                    modifyRuleUsing: fn (Unique $rule) => $rule->where('content_type', static::slug()),
                ),
            Select::make('status')
                ->enum(PublicationStatus::class)
                ->options(collect(PublicationStatus::cases())->mapWithKeys(
                    fn (PublicationStatus $status) => [$status->value => $status->label()],
                ))
                ->default(PublicationStatus::Draft)
                ->required(),
            DateTimePicker::make('published_at'),
            DateTimePicker::make('scheduled_at'),
        ];
    }

    /** @return array<int, \Filament\Schemas\Components\Component> */
    protected function contentFields(): array
    {
        return [];
    }

    /** @return array<int, Section> */
    protected function seoSections(): array
    {
        if (! FilamentContent::modules()->enabled('seo')) {
            return [];
        }

        return [
            Section::make('SEO')
                ->collapsed()
                ->schema([
                    TextInput::make('meta_title')
                        ->maxLength(255),
                    Textarea::make('meta_description')
                        ->rows(3)
                        ->maxLength(320),
                ])
                ->statePath('seo'),
        ];
    }
}
