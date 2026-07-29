<?php

namespace Xentixar\FilamentContent\Editor;

use Filament\Forms\Components\RichEditor\TipTapExtensions\ImageExtension;

class ImageCaptionExtension extends ImageExtension
{
    /**
     * @return array<string, array<mixed>>
     */
    public function addAttributes(): array
    {
        return [
            ...parent::addAttributes(),
            'caption' => [
                'parseHTML' => function ($DOMNode) {
                    if ($DOMNode->hasAttribute('data-caption')) {
                        return $DOMNode->getAttribute('data-caption') ?: null;
                    }

                    $parent = $DOMNode->parentNode;

                    if (! $parent || $parent->nodeName !== 'figure') {
                        return null;
                    }

                    foreach ($parent->childNodes as $child) {
                        if ($child->nodeName === 'figcaption') {
                            return trim($child->textContent) ?: null;
                        }
                    }

                    return null;
                },
                'renderHTML' => fn ($attributes) => filled($attributes->caption ?? null)
                    ? ['data-caption' => $attributes->caption]
                    : [],
            ],
        ];
    }
}
