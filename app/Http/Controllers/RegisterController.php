<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\ConflictException;
use App\Validators\RegisterValidator;
use Exception;
use Illuminate\Http\Request;
use Src\Application\UserRegisterService;

class RegisterController extends Controller
{
    public function __construct(private UserRegisterService $registerService)
    {
    }

    public function register(Request $request)
    {
        try {
            RegisterValidator::validate($request);

            $this->registerService->register($request->input('email'));

            return response()->json(['status' => 'ok'], 201);

        } catch(BadRequestException $e){
            return response()->json(['error' => 'Invalid or missing "email" parameter.'], 400);
        } catch (ConflictException $e) {
            return response()->json(['error' => 'Email already registered.'], 409);
        } catch(Exception $e){
            return response()->json(['error' => 'Internal server error.'], 500);
        }
    }
}
