<?php

/** @var Router $router */
use Laravel\Lumen\Routing\Router;

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->post('/register', 'RegisterController@register');
$router->post('/token', 'TokenController@authenticate');

$router->group(['middleware' => 'jwt'], function () use ($router) {
    $router->get('/analytics/search', 'SearchCategoriesController@searchCategories');
    $router->get('/analytics/games', 'AnalyticsGamesController@analyzeGames');
});

$router->get('/', function () use ($router) {
    return $router->app->version();
});
