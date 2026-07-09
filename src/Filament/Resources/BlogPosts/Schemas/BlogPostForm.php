<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts\Schemas;

use Filament\Schemas\Schema;
use Xentixar\FilamentContent\ContentTypes\BlogPost;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return app(BlogPost::class)->form($schema);
    }
}
