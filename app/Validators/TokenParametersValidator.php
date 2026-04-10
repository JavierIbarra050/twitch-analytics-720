<?php

namespace App\Validators;

use App\Exceptions\BadRequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TokenParametersValidator
{
    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public static function validate(Request $request): void
    {
        $rules = [
            'email' => 'required | email | max:255',
            'api_key' => 'required | string | max:32',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            throw new BadRequestException();
        }
    }
}
