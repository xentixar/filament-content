<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ManagesContentEntry;

class CreateBlogPost extends CreateRecord
{
    use ManagesContentEntry;

    protected static string $resource = BlogPostResource::class;
}
