<?php

namespace Xentixar\FilamentContent\Taxonomies;

use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;
use Xentixar\FilamentContent\Contracts\Taxonomy;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\Term;

abstract class BaseTaxonomy implements Taxonomy
{
    public static function pluralLabel(): string
    {
        return Str::plural(static::label());
    }

    public static function hierarchical(): bool
    {
        return false;
    }

    public static function navigationIcon(): string|BackedEnum|Htmlable|null
    {
        return 'heroicon-o-tag';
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
                Section::make(static::label())
                    ->description('Name, URL slug, and optional description.')
                    ->columns(1)
                    ->schema($this->termFields()),
            ]);
    }

    /** @return array<int, Component> */
    protected function termFields(): array
    {
        return [
            $this->nameField(),
            TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->unique(
                    table: Term::class,
                    column: 'slug',
                    ignoreRecord: true,
                    modifyRuleUsing: fn (Unique $rule) => $rule->where('taxonomy', static::slug()),
                ),
            Textarea::make('description')
                ->rows(3),
            ...$this->hierarchyFields(),
        ];
    }

    /** @return array<int, Component> */
    protected function hierarchyFields(): array
    {
        if (! static::hierarchical()) {
            return [];
        }

        return [
            Select::make('parent_id')
                ->label('Parent category')
                ->searchable()
                ->options(function (?Term $record): array {
                    $excludeId = $record?->id;

                    return Term::query()
                        ->forTaxonomy(static::slug())
                        ->when($excludeId !== null, fn ($query) => $query->where('id', '!=', $excludeId))
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all();
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('entries_count')
                    ->counts('entries')
                    ->label('Used by')
                    ->badge()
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
                BulkActionGroup::make([
                    StandardActions::deleteBulk(DeleteBulkAction::make()),
                ]),
            ]);
    }

    protected function nameField(): TextInput
    {
        return TextInput::make('name')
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
}
