<?php

namespace App\Validators;

use App\Exceptions\BadRequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SearchCategoriesValidator
{
    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public static function validate(Request $request): void
    {
        $rules = [
            'query' => 'required|string|min:1|max:100',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            throw new BadRequestException();
        }
    }
}
