<?php

namespace Xentixar\FilamentContent\Filament\Resources;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Filament\Resources\BlogPostResource\Pages\CreateBlogPost;
use Xentixar\FilamentContent\Filament\Resources\BlogPostResource\Pages\EditBlogPost;
use Xentixar\FilamentContent\Filament\Resources\BlogPostResource\Pages\ListBlogPosts;

class BlogPostResource extends ContentEntryResource
{
    protected static string $contentType = BlogPost::class;

    public static function getPages(): array
    {
        return [
            'index' => ListBlogPosts::route('/'),
            'create' => CreateBlogPost::route('/create'),
            'edit' => EditBlogPost::route('/{record}/edit'),
        ];
    }
}
