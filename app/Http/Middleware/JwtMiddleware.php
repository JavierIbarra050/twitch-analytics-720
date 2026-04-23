<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use App\Exceptions\UnauthorizedException;

class JwtMiddleware
{
    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function handle(Request $request, Closure $next)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !preg_match('/^Bearer\s+(.*)$/i', $authHeader, $matches)) {
            throw new UnauthorizedException();
        }

        $token = trim($matches[1]);

        $secret = env('JWT_SECRET');
        if (empty($secret)) {
            throw new Exception('JWT_SECRET is not configured.');
        }

        try {
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));

            $request->attributes->set('auth', $decoded);

            return $next($request);
        } catch (Exception $e) {
            throw new UnauthorizedException();
        }
    }
}
