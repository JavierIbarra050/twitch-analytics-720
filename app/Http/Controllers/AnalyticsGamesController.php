<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\UnauthorizedException;
use App\Validators\AnalyticsGamesValidator;
use Exception;
use Illuminate\Http\Request;
use Src\Application\AnalyticsGamesService;

class AnalyticsGamesController extends Controller
{
    public function __construct(private AnalyticsGamesService $gamesService)
    {
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function analyzeGames(Request $request)
    {
        try {
            AnalyticsGamesValidator::validate($request);
            $limit = (int) $request->query('limit', 3);
            $games = $this->gamesService->getGames($limit);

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
