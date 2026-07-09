<?php

namespace Xentixar\FilamentContent\ContentTypes;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Xentixar\FilamentContent\Filament\Resources\BlogPostResource;

class BlogPost extends BaseContentType
{
    public static function slug(): string
    {
        return 'blog_post';
    }

    public static function label(): string
    {
        return 'Blog Post';
    }

    public static function resource(): string
    {
        return BlogPostResource::class;
    }

    public static function navigationIcon(): string
    {
        return 'heroicon-o-newspaper';
    }

    public static function navigationSort(): ?int
    {
        return 1;
    }

    protected function contentFields(): array
    {
        return [
            Textarea::make('excerpt')
                ->rows(3)
                ->maxLength(500),
            RichEditor::make('body')
                ->columnSpanFull()
                ->extraInputAttributes(['style' => 'min-height: 20rem']),
        ];
    }

    public function table(Table $table): Table
    {
        return parent::table($table)
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('data.excerpt')
                    ->label('Excerpt')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label()),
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
            ]);
    }
}
