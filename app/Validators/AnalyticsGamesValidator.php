<?php

namespace App\Validators;

use App\Exceptions\BadRequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AnalyticsGamesValidator
{
    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public static function validate(Request $request): void
    {
        $rules = [
            'limit' => 'nullable|integer|min:1|max:3',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            throw new BadRequestException();
        }
    }
}
