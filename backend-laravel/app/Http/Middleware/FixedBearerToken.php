<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FixedBearerToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        $expectedToken = trim((string) config('app.api_bearer_token', 'my-secret-token'));
        $authHeader = $request->header('Authorization');
        
        if (!$authHeader || !preg_match('/^Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $providedToken = trim($matches[1] ?? '');
        if ($providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
            \Log::warning('Invalid API bearer token', [
                'provided_length' => strlen($providedToken),
                'expected_length' => strlen($expectedToken),
            ]);
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
