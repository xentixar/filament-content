<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ManagesContentEntry;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ProvidesAiActions;

class CreateBlogPost extends CreateRecord
{
    use ManagesContentEntry;
    use ProvidesAiActions;

    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return $this->aiHeaderActions();
    }
}
