<?php

namespace Xentixar\FilamentContent\ContentTypes;

use Filament\Forms\Components\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Xentixar\FilamentContent\Media\MediaPath;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Taxonomies\Category;
use Xentixar\FilamentContent\Taxonomies\Tag;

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
        $fields = [];

        if (FilamentContent::modules()->enabled('media')) {
            $fields[] = FileUpload::make('featured_image')
                ->label('Featured image')
                ->image()
                ->disk(MediaPath::disk())
                ->directory(MediaPath::directory())
                ->columnSpanFull();
        }

        $fields[] = Textarea::make('excerpt')
            ->rows(3)
            ->maxLength(500)
            ->columnSpanFull();

        if ($this->usesBlockBuilder()) {
            $fields[] = Builder::make('blocks')
                ->label('Content blocks')
                ->blocks(FilamentContent::blocks()->filamentBlocks())
                ->collapsible()
                ->columnSpanFull();
        } else {
            $fields[] = RichEditor::make('body')
                ->columnSpanFull()
                ->extraInputAttributes(['style' => 'min-height: 20rem;max-height: 50rem;overflow-y: auto;']);
        }

        return $fields;
    }

    protected function usesBlockBuilder(): bool
    {
        return FilamentContent::modules()->enabled('block_builder')
            && FilamentContent::config('editor.driver') === 'block';
    }

    public function table(Table $table): Table
    {
        $columns = [
            TextColumn::make('title')
                ->searchable()
                ->sortable(),
            TextColumn::make('data.excerpt')
                ->label('Excerpt')
                ->limit(50)
                ->toggleable(),
            TextColumn::make('terms.name')
                ->label('Categories')
                ->badge()
                ->toggleable()
                ->getStateUsing(fn ($record) => $record->terms()->where('taxonomy', Category::slug())->pluck('name')),
            TextColumn::make('tags')
                ->label('Tags')
                ->badge()
                ->toggleable()
                ->getStateUsing(fn ($record) => $record->terms()->where('taxonomy', Tag::slug())->pluck('name')),
            TextColumn::make('status')
                ->badge()
                ->formatStateUsing(fn ($state) => $state->getLabel()),
            TextColumn::make('author.name')
                ->label('Author')
                ->toggleable(),
            TextColumn::make('published_at')
                ->dateTime()
                ->sortable(),
        ];

        if (FilamentContent::modules()->enabled('analytics')) {
            $columns[] = TextColumn::make('views_count')
                ->counts('views')
                ->label('Views')
                ->sortable();
        }

        $columns[] = TextColumn::make('updated_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);

        return parent::table($table)->columns($columns);
    }
}
