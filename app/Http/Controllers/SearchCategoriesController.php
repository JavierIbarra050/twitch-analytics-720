<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\ConflictException;
use App\Exceptions\UnauthorizedException;
use Exception;
use Illuminate\Http\Request;
use App\Validators\SearchCategoriesValidator;
use Src\Application\SearchCategoriesService;

class SearchCategoriesController extends Controller
{
    public function __construct(private SearchCategoriesService $categoriesService)
    {
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function searchCategories(Request $request)
    {
        try {
            SearchCategoriesValidator::validate($request);
            $query = $request->query('query');

            $categories = $this->categoriesService->search($query);
            return response()->json($categories, 200);
        } catch (BadRequestException $e) {
            return response()->json(['error' => 'Invalid or missing "query" parameter.'], 400);
        } catch (UnauthorizedException $e) {
            return response()->json(['error' => 'Unauthorized. Token is invalid or has expired.'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => 'Internal server error.'], 500);
        }
    }
}
