<?php

namespace Tests\Unit;

use App\Exceptions\UnauthorizedException;
use App\Http\Middleware\JwtMiddleware;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Tests\TestCase;

class MiddlewareTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenNoAuthorizationHeaderThrowsUnauthorized(): void
    {
        $middleware = new JwtMiddleware();

        $request = Request::create('/any', 'GET');

        $this->expectException(UnauthorizedException::class);

        $middleware->handle($request, function () {
        });
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenInvalidTokenThrowsUnauthorized(): void
    {
        $middleware = new JwtMiddleware();

        $request = Request::create('/any', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => 'Bearer invalid-token']);

        $this->expectException(UnauthorizedException::class);
        $middleware->handle($request, function () {
        });
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidTokenAllowsRequest(): void
    {
        $secret = env('JWT_SECRET');

        $payload = ["sub" => "test@test.com"];

        $token = JWT::encode($payload, $secret, 'HS256');

        $middleware = new JwtMiddleware();

        $request = Request::create('/any', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => "Bearer $token"]);

        $response = $middleware->handle($request, function ($req) {
            return 'passed';
        });

        $this->assertEquals('passed', $response);
    }
}
