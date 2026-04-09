<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\UnauthorizedException;
use App\Validators\TokenParametersValidator;
use Exception;
use Illuminate\Http\Request;
use Src\Application\TokenService;
use Src\Domain\User;

class TokenController extends Controller
{
    public function __construct(private TokenService $tokenService)
    {
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function authenticate(Request $request)
    {
        try {
            TokenParametersValidator::validate($request);
            $user = new User($request->input('email'));
            $user->setApiKey($request->input('apiKey'));

            $isRegistered = $this->tokenService->authenticate($user);
            if (!$isRegistered) {
                throw new UnauthorizedException();
            }
            $this->tokenService->createJWT($user);
            return response()->json(['token' => $user->getJwt(), 'expires_in' => 259200], 200);
        } catch (BadRequestException $e) {
            return response()->json(['error' => 'Invalid or missing parameters.'], 400);
        } catch (UnauthorizedException $e) {
            return response()->json(['error' => 'Invalid credentials.'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => 'Internal server error.'], 500);
        }
    }
}
