<?php

namespace Xentixar\FilamentContent\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Textarea;
use Xentixar\FilamentContent\Contracts\ContentBlock;

class ParagraphBlock implements ContentBlock
{
    public static function name(): string
    {
        return 'paragraph';
    }

    public static function label(): string
    {
        return 'Paragraph';
    }

    public function filamentBlock(): Block
    {
        return Block::make(static::name())
            ->label(static::label())
            ->schema([
                Textarea::make('content')
                    ->label('Paragraph')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function render(array $data): string
    {
        $content = trim($data['content'] ?? '');

        if ($content === '') {
            return '';
        }

        $paragraphs = preg_split("/\R{2,}/", $content) ?: [];

        return collect($paragraphs)
            ->map(fn (string $paragraph): string => '<p>'.nl2br(e(trim($paragraph)), false).'</p>')
            ->implode("\n");
    }
}
