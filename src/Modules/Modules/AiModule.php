<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Xentixar\FilamentContent\Ai\AiClient;
use Xentixar\FilamentContent\Ai\ContentAssistant;
use Xentixar\FilamentContent\Modules\BaseModule;

class AiModule extends BaseModule
{
    public static function name(): string
    {
        return 'ai';
    }

    public function register(): void
    {
        app()->singleton(AiClient::class);
        app()->singleton(ContentAssistant::class);
    }
}
