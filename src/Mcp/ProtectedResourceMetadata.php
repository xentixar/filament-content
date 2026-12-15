<?php

namespace Xentixar\FilamentContent\Mcp;

use Illuminate\Http\JsonResponse;

class ProtectedResourceMetadata
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'resource' => url(config('filament-content.mcp.path', 'mcp/content')),
            'authorization_servers' => [config('filament-content.mcp.authorization_server')],
            'scopes_supported' => ['mcp:use'],
            'bearer_methods_supported' => ['header'],
        ]);
    }
}
