<?php

namespace Xentixar\FilamentContent\Mcp\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\TransientToken;
use Symfony\Component\HttpFoundation\Response;
use Xentixar\FilamentContent\Mcp\TokenManager;

class AuthenticateMcp
{
    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next, string $guard): Response
    {
        if (blank($request->bearerToken()) || ! $this->isTokenUser($request->user($guard))) {
            $response = response()->json(['message' => 'Unauthenticated.'], 401);

            if (Route::has('filament-content.mcp.metadata')) {
                $response->header('WWW-Authenticate', 'Bearer resource_metadata="'.route('filament-content.mcp.metadata').'"');
            }

            return $response;
        }

        Auth::shouldUse($guard);

        return $next($request);
    }

    private function isTokenUser(?Authenticatable $user): bool
    {
        if ($user === null) {
            return false;
        }

        $token = method_exists($user, 'currentAccessToken') ? $user->currentAccessToken() : null;

        return match (true) {
            $token instanceof TransientToken => false,
            $token instanceof PersonalAccessToken => in_array(TokenManager::READ, $token->abilities ?? [], true),
            default => true,
        };
    }
}
