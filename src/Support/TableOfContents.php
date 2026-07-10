<?php

namespace Xentixar\FilamentContent\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Str;

class TableOfContents
{
    /**
     * @param  list<string>  $levels
     * @return array{body: string, items: list<array{id: string, text: string, level: int}>}
     */
    public function process(string $html, array $levels = ['h2', 'h3', 'h4'], int $minHeadings = 2): array
    {
        $levels = array_values(array_intersect(['h2', 'h3', 'h4', 'h5', 'h6'], $levels));

        if ($levels === []) {
            return ['body' => $html, 'items' => []];
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);

        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="fc-toc-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('fc-toc-root');

        if (! $root instanceof DOMElement) {
            return ['body' => $html, 'items' => []];
        }

        $xpath = new DOMXPath($document);
        $query = implode(' | ', array_map(
            static fn (string $level): string => ".//{$level}",
            $levels,
        ));

        $headings = $xpath->query($query, $root);

        if ($headings === false || $headings->length < $minHeadings) {
            return ['body' => $html, 'items' => []];
        }

        $items = [];
        $usedIds = [];

        foreach ($headings as $heading) {
            if (! $heading instanceof DOMElement) {
                continue;
            }

            $text = trim($heading->textContent ?? '');

            if ($text === '') {
                continue;
            }

            if ($heading->hasAttribute('id') && $heading->getAttribute('id') !== '') {
                $id = $heading->getAttribute('id');
            } else {
                $id = $this->uniqueId(Str::slug($text), $usedIds);
                $heading->setAttribute('id', $id);
            }

            $usedIds[$id] = true;

            $items[] = [
                'id' => $id,
                'text' => $text,
                'level' => (int) substr($heading->tagName, 1),
            ];
        }

        if (count($items) < $minHeadings) {
            return ['body' => $html, 'items' => []];
        }

        $body = '';

        foreach ($root->childNodes as $child) {
            $body .= $document->saveHTML($child);
        }

        return ['body' => $body, 'items' => $items];
    }

    /** @param  array<string, true>  $usedIds */
    protected function uniqueId(string $base, array &$usedIds): string
    {
        if ($base === '') {
            $base = 'section';
        }

        $id = $base;
        $suffix = 2;

        while (isset($usedIds[$id])) {
            $id = "{$base}-{$suffix}";
            $suffix++;
        }

        return $id;
    }
}
