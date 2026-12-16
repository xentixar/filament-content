<?php

namespace Xentixar\FilamentContent\Modules\Modules;

use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;
use Laravel\Mcp\Server\Middleware\AddWwwAuthenticateHeader;
use LogicException;
use Xentixar\FilamentContent\Mcp\ContentServer;
use Xentixar\FilamentContent\Mcp\Middleware\AuthenticateMcp;
use Xentixar\FilamentContent\Mcp\ProtectedResourceMetadata;
use Xentixar\FilamentContent\Modules\BaseModule;

class McpModule extends BaseModule
{
    public static function name(): string
    {
        return 'mcp';
    }

    public function boot(): void
    {
        if (! class_exists(Mcp::class)) {
            throw new LogicException('The Filament Content MCP module requires laravel/mcp ^1.4.');
        }

        $oauth = config('filament-content.mcp.oauth', false);
        $path = trim(config('filament-content.mcp.path', 'mcp/content'), '/');
        $guard = config('filament-content.mcp.guard');

        if ($oauth && blank(config('filament-content.mcp.authorization_server'))) {
            throw new LogicException('MCP OAuth requires an external authorization server URL.');
        }

        if ($oauth && blank($guard)) {
            throw new LogicException('External MCP OAuth requires a guard that validates resource-bound access tokens.');
        }

        $guard = $guard ?: 'sanctum';

        $route = Mcp::web($path, ContentServer::class)
            ->middleware([AuthenticateMcp::class.':'.$guard, ...config('filament-content.mcp.middleware', ['throttle:60,1'])])
            ->name('filament-content.mcp');

        if ($oauth) {
            Route::get('/.well-known/oauth-protected-resource/'.$path, ProtectedResourceMetadata::class)
                ->name('filament-content.mcp.metadata');

            $route->withoutMiddleware(AddWwwAuthenticateHeader::class);
        }
    }
}
