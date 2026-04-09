<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\UnauthorizedException;
use App\Validators\TokenParametersValidator;
use Exception;
use Illuminate\Http\Request;
use Src\Domain\User;

class TokenController extends Controller
{
    public function __construct()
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

            //ToDo
            //$this->tokenService->authenticate($user);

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
