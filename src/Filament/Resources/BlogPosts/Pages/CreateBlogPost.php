<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\HasIconCreateFormActions;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ManagesContentEntry;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ProvidesAiActions;
use Xentixar\FilamentContent\Models\ContentEntry;

/** @extends CreateRecord<ContentEntry> */
class CreateBlogPost extends CreateRecord
{
    use HasIconCreateFormActions;
    use ManagesContentEntry;
    use ProvidesAiActions;

    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return $this->aiHeaderActions();
    }
}
