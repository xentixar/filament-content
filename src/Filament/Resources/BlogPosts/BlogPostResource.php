<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts;

use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Filament\Resources\Base\ContentEntryResource;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages\CreateBlogPost;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages\EditBlogPost;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages\ListBlogPosts;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\Schemas\BlogPostForm;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\Tables\BlogPostsTable;

class BlogPostResource extends ContentEntryResource
{
    protected static string $contentType = BlogPost::class;

    public static function form(Schema $schema): Schema
    {
        return BlogPostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BlogPostsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBlogPosts::route('/'),
            'create' => CreateBlogPost::route('/create'),
            'edit' => EditBlogPost::route('/{record}/edit'),
        ];
    }
}
