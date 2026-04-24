<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\UnauthorizedException;
use Exception;
use Illuminate\Http\Request;

class AnalyticsGamesController extends Controller
{
    public function __construct(/* private AnalyticsGamesService $analyticsGamesService */)
    {
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function analyzeGames(Request $request)
    {
        try {
            //TODO: Validator del endpoint
            //AnalyticsGamesValidator::validate($request);
            $limit = $request->query('limit');

            //TODO: Service del endpoint, argumento -> limit
            $games = null; //$this->analyticsGamesService->getTopGames($limit);

            return response()->json($games, 200);
        } catch (BadRequestException $e) {
            return response()->json(['error' => 'Invalid limit parameter. Must be between 1 and 3.'], 400);
        } catch (UnauthorizedException $e) {
            return response()->json(['error' => 'Unauthorized. Token is invalid or has expired.'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => 'Internal server error.'], 500);
        }
    }
}
