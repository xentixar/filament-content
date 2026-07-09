<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\Blocks\ImageBlock;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Modules\BaseModule;

class MediaModule extends BaseModule
{
    public static function name(): string
    {
        return 'media';
    }

    public function boot(): void
    {
        if (FilamentContent::modules()->enabled('block_builder')) {
            app(BlockRegistry::class)->register(ImageBlock::class);
        }
    }
}
