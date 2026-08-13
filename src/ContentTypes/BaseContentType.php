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
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;
use Xentixar\FilamentContent\Contracts\ContentType;
use Xentixar\FilamentContent\Contracts\Taxonomy;
use Xentixar\FilamentContent\Enums\PublicationStatus;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Filament\AdminPanel;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;

abstract class BaseContentType implements ContentType
{
    public static function pluralLabel(): string
    {
        return Str::plural(static::label());
    }

    public static function navigationIcon(): string|BackedEnum|Htmlable|null
    {
        return 'heroicon-o-document-text';
    }

    public static function navigationGroup(): ?string
    {
        return AdminPanel::navigationGroup();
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
                Section::make()
                    ->schema([
                        $this->titleField()->columnSpanFull(),
                    ]),
                ...$this->contentSections(),
                Section::make('Publishing')
                    ->description('URL slug, visibility, and publication schedule.')
                    ->columns(2)
                    ->schema($this->publishingFields()),
                ...$this->taxonomySections(),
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
                    ->formatStateUsing(fn (PublicationStatus $state): string => $state->getLabel()),
                TextColumn::make('author_display_name')
                    ->label('Author')
                    ->toggleable()
                    ->getStateUsing(fn (ContentEntry $record): ?string => $record->authorName()),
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
                        fn (PublicationStatus $status) => [$status->value => $status->getLabel()],
                    )),
                TrashedFilter::make(),
            ])
            ->recordActions([
                StandardActions::edit(EditAction::make()),
                StandardActions::delete(DeleteAction::make()),
                StandardActions::forceDelete(ForceDeleteAction::make()),
                StandardActions::restore(RestoreAction::make()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    StandardActions::deleteBulk(DeleteBulkAction::make()),
                    StandardActions::forceDeleteBulk(ForceDeleteBulkAction::make()),
                    StandardActions::restoreBulk(RestoreBulkAction::make()),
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

    /** @return array<int, Section> */
    protected function contentSections(): array
    {
        $fields = $this->contentFields();

        if ($fields === []) {
            return [];
        }

        return [
            Section::make('Content')
                ->description('Main content for this entry.')
                ->columns(1)
                ->schema($fields)
                ->statePath('data'),
        ];
    }

    /** @return array<int, Section> */
    protected function taxonomySections(): array
    {
        $fields = $this->taxonomyFields();

        if ($fields === []) {
            return [];
        }

        return [
            Section::make('Organization')
                ->description('Categories and tags used to classify this entry.')
                ->columns(1)
                ->schema($fields),
        ];
    }

    /** @return array<int, Component> */
    protected function publishingFields(): array
    {
        $fields = [];

        if (FilamentContent::modules()->enabled('localization')) {
            $fields[] = Select::make('locale')
                ->label('Locale')
                ->options(FilamentContent::locale()->supported())
                ->default(FilamentContent::locale()->default())
                ->required()
                ->columnSpanFull();
        }

        $fields[] = TextInput::make('slug')
            ->required()
            ->maxLength(255)
            ->columnSpanFull()
            ->unique(
                table: ContentEntry::class,
                column: 'slug',
                ignoreRecord: true,
                modifyRuleUsing: function (Unique $rule, Get $get): Unique {
                    $rule->where('content_type', static::slug());

                    if (FilamentContent::modules()->enabled('localization')) {
                        $rule->where('locale', $get('locale') ?? FilamentContent::locale()->default());
                    }

                    return $rule;
                },
            );
        $fields[] = Select::make('status')
            ->enum(PublicationStatus::class)
            ->options(collect(PublicationStatus::cases())->mapWithKeys(
                fn (PublicationStatus $status) => [$status->value => $status->getLabel()],
            ))
            ->default(PublicationStatus::Draft)
            ->required();
        $fields[] = Select::make('author_id')
            ->label('Author')
            ->relationship('author', 'name')
            ->searchable()
            ->preload()
            ->nullable()
            ->columnSpanFull();
        $fields[] = DateTimePicker::make('published_at');
        $fields[] = DateTimePicker::make('scheduled_at');

        if (FilamentContent::modules()->enabled('password_protection')) {
            $fields[] = TextInput::make('password')
                ->password()
                ->revealable()
                ->maxLength(255)
                ->columnSpanFull()
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText('Visitors must enter this password to read the post. Leave blank to keep unchanged.');
            $fields[] = Toggle::make('remove_password')
                ->label('Remove password protection')
                ->default(false)
                ->visibleOn('edit')
                ->columnSpanFull();
        }

        return $fields;
    }

    /** @return array<int, Component> */
    protected function contentFields(): array
    {
        return [];
    }

    /** @return array<int, Component> */
    protected function taxonomyFields(): array
    {
        return FilamentContent::taxonomies()
            ->all()
            ->map(function (Taxonomy $taxonomy): Select {
                $slug = $taxonomy::slug();

                return Select::make("{$slug}_ids")
                    ->label($taxonomy::pluralLabel())
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull()
                    ->options(fn (): array => Term::query()
                        ->forTaxonomy($slug)
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all());
            })
            ->values()
            ->all();
    }

    /** @return array<int, Section> */
    protected function seoSections(): array
    {
        if (! FilamentContent::modules()->enabled('seo')) {
            return [];
        }

        return [
            Section::make('SEO')
                ->description('Search engine title and description. Leave blank to use defaults.')
                ->collapsed()
                ->columns(1)
                ->schema([
                    TextInput::make('meta_title')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('meta_description')
                        ->rows(3)
                        ->maxLength(320)
                        ->columnSpanFull(),
                ])
                ->statePath('seo'),
        ];
    }
}
