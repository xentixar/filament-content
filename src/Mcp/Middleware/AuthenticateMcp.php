<?php

namespace Xentixar\FilamentContent\Mcp\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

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
        return $user !== null && (
            ! method_exists($user, 'currentAccessToken')
            || ! is_a($user->currentAccessToken() ?? '', 'Laravel\\Sanctum\\TransientToken')
        );
    }
}
