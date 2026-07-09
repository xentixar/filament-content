<?php

namespace Xentixar\FilamentContent\Ai;

use Illuminate\Support\Str;

class ContentAssistant
{
    public function __construct(
        protected AiClient $client,
    ) {}

    public function generateExcerpt(string $title, string $body): string
    {
        $text = $this->client->complete(
            "Write a concise blog post excerpt for the article below. Use at most 2 sentences and no quotation marks.\n\nTitle: {$title}\n\nBody:\n{$body}",
        );

        return Str::limit(trim($text), 500, '');
    }

    public function generateMetaDescription(string $title, string $body): string
    {
        $text = $this->client->complete(
            "Write an SEO meta description for the article below. Use at most 160 characters and no quotation marks.\n\nTitle: {$title}\n\nBody:\n{$body}",
        );

        return Str::limit(trim($text), 320, '');
    }
}
