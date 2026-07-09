<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts\Tables;

use Filament\Tables\Table;
use Xentixar\FilamentContent\ContentTypes\BlogPost;

class BlogPostsTable
{
    public static function configure(Table $table): Table
    {
        return app(BlogPost::class)->table($table);
    }
}
