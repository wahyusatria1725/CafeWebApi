<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Passport\Exceptions\MissingScopeException;

class CheckPassportClient
{
    public function handle(Request $request, Closure $next, ...$scopes)
    {
        // Jika request tidak punya user (M2M) dan tidak punya client token
        if (! $request->user('api') && ! $request->bearerToken()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Cek Scope secara manual jika diperlukan
        foreach ($scopes as $scope) {
            if ($request->user('api') && ! $request->user('api')->tokenCan($scope)) {
                throw new MissingScopeException($scope);
            }
        }

        return $next($request);
    }
}