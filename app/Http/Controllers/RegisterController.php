<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\ConflictException;
use App\Validators\RegisterValidator;
use Exception;
use Illuminate\Http\Request;
use Src\Application\UserRegisterService;
use Src\Domain\User;

class RegisterController extends Controller
{
    public function __construct(private UserRegisterService $registerService)
    {
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function register(Request $request)
    {
        try {
            RegisterValidator::validate($request);
            $user = new User($request->input('email'));
            $this->registerService->register($user);

            return response()->json(['email' => $user->getEmail(),'api_key' => $user->getApiKey()], 201);
        } catch (BadRequestException $e) {
            return response()->json(['error' => 'Invalid or missing "email" parameter.'], 400);
        } catch (ConflictException $e) {
            return response()->json(['error' => 'Email already registered.'], 409);
        } catch (Exception $e) {
            return response()->json(['error' => 'Internal server error.'], 500);
        }
    }
}
