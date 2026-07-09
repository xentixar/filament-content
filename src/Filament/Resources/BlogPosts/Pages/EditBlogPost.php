<?php

namespace Xentixar\FilamentContent\Filament\Resources\BlogPosts\Pages;

use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Xentixar\FilamentContent\Filament\Resources\BlogPosts\BlogPostResource;
use Xentixar\FilamentContent\Filament\Resources\Concerns\ManagesContentEntry;

class EditBlogPost extends EditRecord
{
    use ManagesContentEntry;

    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
