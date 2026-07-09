<?php

namespace Xentixar\FilamentContent\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Xentixar\FilamentContent\Contracts\ContentBlock;

class QuoteBlock implements ContentBlock
{
    public static function name(): string
    {
        return 'quote';
    }

    public static function label(): string
    {
        return 'Quote';
    }

    public function filamentBlock(): Block
    {
        return Block::make(static::name())
            ->label(static::label())
            ->schema([
                Textarea::make('content')
                    ->label('Quote')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('citation')
                    ->label('Citation')
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }

    public function render(array $data): string
    {
        $content = trim($data['content'] ?? '');

        if ($content === '') {
            return '';
        }

        $html = '<blockquote><p>'.nl2br(e($content), false).'</p>';

        if ($citation = trim($data['citation'] ?? '')) {
            $html .= '<cite>'.e($citation).'</cite>';
        }

        return $html.'</blockquote>';
    }
}
