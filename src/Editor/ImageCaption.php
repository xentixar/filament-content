<?php

namespace Xentixar\FilamentContent\Editor;

class ImageCaption
{
    public static function enrichHtml(string $html): string
    {
        if (! str_contains($html, 'data-caption')) {
            return $html;
        }

        return preg_replace_callback(
            '/<img\b([^>]*?)\sdata-caption=(["\'])(.*?)\2([^>]*?)>/i',
            function (array $matches): string {
                $caption = html_entity_decode($matches[3], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $attrs = trim($matches[1].' '.$matches[4]);

                $img = '<img'.($attrs !== '' ? ' '.$attrs : '').'>';

                if ($caption === '') {
                    return $img;
                }

                return '<figure>'.$img.'<figcaption>'.e($caption).'</figcaption></figure>';
            },
            $html,
        ) ?? $html;
    }
}
