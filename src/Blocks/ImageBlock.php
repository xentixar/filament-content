<?php

namespace Xentixar\FilamentContent\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Xentixar\FilamentContent\Contracts\ContentBlock;
use Xentixar\FilamentContent\Media\MediaPath;

class ImageBlock implements ContentBlock
{
    public static function name(): string
    {
        return 'image';
    }

    public static function label(): string
    {
        return 'Image';
    }

    public function filamentBlock(): Block
    {
        return Block::make(static::name())
            ->label(static::label())
            ->schema([
                FileUpload::make('image')
                    ->label('Image')
                    ->image()
                    ->disk(MediaPath::disk())
                    ->directory(MediaPath::directory())
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('alt')
                    ->label('Alt text')
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('caption')
                    ->label('Caption')
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }

    public function render(array $data): string
    {
        $url = MediaPath::url($data['image'] ?? null);

        if ($url === null) {
            return '';
        }

        $alt = e(trim($data['alt'] ?? ''));
        $html = '<figure><img src="'.e($url).'" alt="'.$alt.'" loading="lazy">';

        if ($caption = trim($data['caption'] ?? '')) {
            $html .= '<figcaption>'.e($caption).'</figcaption>';
        }

        return $html.'</figure>';
    }
}
