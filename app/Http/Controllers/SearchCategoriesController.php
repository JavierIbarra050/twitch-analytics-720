<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\ConflictException;
use App\Exceptions\UnauthorizedException;
use Exception;
use Illuminate\Http\Request;

class SearchCategoriesController extends Controller
{
    public function __construct()
    {

    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function searchCategories(Request $request)
    {
        try {
            //SearchCategoriesValidator::validate($request);
            $query = $request->query('query');

            $categories = null; //$this->searchCategoriesService->searchCategories($query);
            return response()->json($categorias, 200);
        } catch (BadRequestException $e) {
            return response()->json(['error' => 'Invalid or missing "query" parameter.'], 400);
        } catch (UnauthorizedException $e) {
            return response()->json(['error' => 'Unauthorized. Token is invalid or has expired.'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => 'Internal server error.'], 500);
        }
    }
}
