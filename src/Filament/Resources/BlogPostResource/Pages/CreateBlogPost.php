<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPostResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Xentixar\FilamentContent\Filament\Resources\BlogPostResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\MutatesContentEntryData;

class CreateBlogPost extends CreateRecord
{
    use MutatesContentEntryData;

    protected static string $resource = BlogPostResource::class;
}
