<?php

namespace Xentixar\FilamentContent\ContentTypes;

use Filament\Forms\Components\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\Actions\LinkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Xentixar\FilamentContent\Editor\ImageCaptionPlugin;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Filament\StandardActions;
use Xentixar\FilamentContent\Media\MediaPath;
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
            $field = FileUpload::make('featured_image')
                ->label('Featured image')
                ->image()
                ->disk(MediaPath::disk())
                ->directory(MediaPath::directory())
                ->columnSpanFull();

            if (FilamentContent::config('media.preserve_filenames', true)) {
                $field->getUploadedFileNameForStorageUsing(
                    fn (FileUpload $component, TemporaryUploadedFile $file): string => MediaPath::slugFilename(
                        $file->getClientOriginalName(),
                        $file->guessExtension(),
                        $component->getDisk(),
                        $component->getDirectory(),
                    ),
                );
            }

            $fields[] = $field;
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
                ->addAction(fn ($action) => StandardActions::add($action))
                ->deleteAction(fn ($action) => StandardActions::remove($action))
                ->columnSpanFull();
        } else {
            $fields[] = $this->richTextBodyField();
        }

        return $fields;
    }

    protected function richTextBodyField(): RichEditor
    {
        $field = RichEditor::make('body')
            ->columnSpanFull()
            ->disableToolbarButtons(['h2', 'h3'])
            ->enableToolbarButtons([['h2', 'h3', 'h4', 'h5', 'h6'], 'textColor'])
            ->extraInputAttributes(['style' => 'min-height: 20rem;max-height: 50rem;overflow-y: auto;']);

        if (FilamentContent::config('editor.custom_text_colors', true)) {
            $field->customTextColors();
        }

        $field->plugins([
            ImageCaptionPlugin::make(),
        ]);

        $field->registerActions([
            LinkAction::make()->fillForm(fn (array $arguments): array => [
                'url' => $arguments['url'] ?? null,
                'shouldOpenInNewTab' => filled($arguments['url'] ?? null)
                    ? (bool) ($arguments['shouldOpenInNewTab'] ?? false)
                    : true,
            ]),
        ]);

        return $field;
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
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('terms.name')
                ->label('Categories')
                ->badge()
                ->toggleable(isToggledHiddenByDefault: true)
                ->getStateUsing(fn ($record) => $record->terms()->where('taxonomy', Category::slug())->pluck('name')),
            TextColumn::make('tags')
                ->label('Tags')
                ->badge()
                ->toggleable(isToggledHiddenByDefault: true)
                ->getStateUsing(fn ($record) => $record->terms()->where('taxonomy', Tag::slug())->pluck('name')),
            TextColumn::make('status')
                ->badge()
                ->formatStateUsing(fn ($state) => $state->getLabel()),
            TextColumn::make('author_display_name')
                ->label('Author')
                ->toggleable(isToggledHiddenByDefault: true)
                ->getStateUsing(fn ($record) => $record->authorName()),
            TextColumn::make('published_at')
                ->dateTime()
                ->sortable(),
        ];

        if (FilamentContent::modules()->enabled('analytics')) {
            $columns[] = TextColumn::make('views_count')
                ->counts('views')
                ->label('Views')
                ->badge()
                ->sortable();
        }

        $columns[] = TextColumn::make('updated_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);

        return parent::table($table)->columns($columns);
    }
}
