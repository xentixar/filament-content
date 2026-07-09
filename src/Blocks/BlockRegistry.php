<?php

namespace Xentixar\FilamentContent\Blocks;

use Filament\Forms\Components\Builder\Block;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use Xentixar\FilamentContent\Contracts\ContentBlock;

class BlockRegistry
{
    /** @var Collection<string, ContentBlock> */
    protected Collection $blocks;

    public function __construct()
    {
        $this->blocks = collect();

        foreach (config('filament-content.blocks', []) as $class) {
            $this->register($class);
        }
    }

    public function register(string $class): void
    {
        if (! is_subclass_of($class, ContentBlock::class)) {
            throw new InvalidArgumentException("{$class} must implement ".ContentBlock::class);
        }

        $this->blocks->put($class::name(), app($class));
    }

    public function get(string $name): ?ContentBlock
    {
        return $this->blocks->get($name);
    }

    /** @return Collection<string, ContentBlock> */
    public function all(): Collection
    {
        return $this->blocks;
    }

    /** @return array<int, Block> */
    public function filamentBlocks(): array
    {
        return $this->blocks
            ->map(fn (ContentBlock $block): Block => $block->filamentBlock())
            ->values()
            ->all();
    }

    /** @param  array<int, array<string, mixed>>  $blocks */
    public function render(array $blocks): string
    {
        return collect($blocks)
            ->map(function (array $block): string {
                $type = $block['type'] ?? null;
                $data = $block['data'] ?? [];

                if (! is_string($type)) {
                    return '';
                }

                $handler = $this->get($type);

                return $handler ? $handler->render($data) : '';
            })
            ->filter()
            ->implode("\n");
    }
}
