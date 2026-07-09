<?php

namespace Xentixar\FilamentContent\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Xentixar\FilamentContent\Contracts\ContentBlock;

class HeadingBlock implements ContentBlock
{
    public static function name(): string
    {
        return 'heading';
    }

    public static function label(): string
    {
        return 'Heading';
    }

    public function filamentBlock(): Block
    {
        return Block::make(static::name())
            ->label(static::label())
            ->schema([
                TextInput::make('content')
                    ->label('Heading')
                    ->required()
                    ->columnSpanFull(),
                Select::make('level')
                    ->options([
                        'h2' => 'Heading 2',
                        'h3' => 'Heading 3',
                        'h4' => 'Heading 4',
                    ])
                    ->default('h2')
                    ->required(),
            ])
            ->columns(2);
    }

    public function render(array $data): string
    {
        $level = $data['level'] ?? 'h2';

        if (! in_array($level, ['h2', 'h3', 'h4'], true)) {
            $level = 'h2';
        }

        $content = e($data['content'] ?? '');

        if ($content === '') {
            return '';
        }

        return "<{$level}>{$content}</{$level}>";
    }
}
