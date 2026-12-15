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
        $external = $oauth && filled(config('filament-content.mcp.authorization_server'));
        $path = trim(config('filament-content.mcp.path', 'mcp/content'), '/');
        $guard = config('filament-content.mcp.guard');

        if ($external && blank($guard)) {
            throw new LogicException('External MCP OAuth requires a guard that validates resource-bound access tokens.');
        }

        $guard = $guard ?: ($oauth ? 'api' : 'sanctum');
        $middleware = [AuthenticateMcp::class.':'.$guard];

        if ($oauth && ! $external) {
            $scopeMiddleware = 'Laravel\\Passport\\Http\\Middleware\\CheckToken';

            if (! class_exists($scopeMiddleware)) {
                throw new LogicException('Filament Content MCP OAuth requires Laravel Passport 13.');
            }

            Mcp::oauthRoutes(registration: (bool) config('filament-content.mcp.oauth_registration', false));
            $middleware[] = $scopeMiddleware.':mcp:use';
        }

        $route = Mcp::web($path, ContentServer::class)
            ->middleware([...$middleware, ...config('filament-content.mcp.middleware', ['throttle:60,1'])])
            ->name('filament-content.mcp');

        if ($external) {
            Route::get('/.well-known/oauth-protected-resource/'.$path, ProtectedResourceMetadata::class)
                ->name('filament-content.mcp.metadata');

            $route->withoutMiddleware(AddWwwAuthenticateHeader::class);
        }
    }
}
