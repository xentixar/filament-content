<?php

namespace Xentixar\FilamentContent\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiClient
{
    public function complete(string $prompt): string
    {
        $apiKey = config('filament-content.ai.api_key');

        if (blank($apiKey)) {
            throw new RuntimeException('Filament Content AI API key is not configured.');
        }

        $response = Http::withToken($apiKey)
            ->timeout((int) config('filament-content.ai.timeout', 30))
            ->post($this->endpoint(), [
                'model' => config('filament-content.ai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ])
            ->throw();

        return trim((string) $response->json('choices.0.message.content'));
    }

    public function configured(): bool
    {
        return filled(config('filament-content.ai.api_key'));
    }

    protected function endpoint(): string
    {
        return rtrim((string) config('filament-content.ai.base_url', 'https://api.openai.com/v1'), '/').'/chat/completions';
    }
}
