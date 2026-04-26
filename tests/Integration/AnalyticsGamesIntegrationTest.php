<?php

namespace Integration;

use App\Exceptions\UnauthorizedException;
use Exception;
use Laravel\Lumen\Testing\WithoutMiddleware;
use Mockery;
use Src\Domain\Repositories\TwitchRepository;
use Tests\TestCase;

class AnalyticsGamesIntegrationTest extends TestCase
{
    use WithoutMiddleware;

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidLimitReturns200WithCalculatedAnalytics(): void
    {
        $mockRepo = Mockery::mock(TwitchRepository::class);

        $mockRepo->shouldReceive('getTopGames')->once()->with(1)
            ->andReturn([
                [
                    "id" => "123",
                    "name" => "Zelda",
                    "box_art_url" => "https://static.net/zelda-{width}x{height}.jpg",
                ],
            ]);

        $mockRepo->shouldReceive('getStreamsByGameIds')->once()->with(['123'])
            ->andReturn([
                [
                    "game_id" => "123",
                    "user_id" => "u1",
                    "user_name" => "Pepe",
                    "viewer_count" => 100,
                ],
                [
                    "game_id" => "123",
                    "user_id" => "u2",
                    "user_name" => "Ibai",
                    "viewer_count" => 500,
                ],
            ]);

        $this->app->instance(TwitchRepository::class, $mockRepo);

        $response = $this->call('GET', '/analytics/games?limit=1');

        $this->assertEquals(200, $response->status());
        $this->seeJsonEquals([
            [
                "id" => "123",
                "name" => "Zelda",
                "box_art_url" => "https://static.net/zelda-285x380.jpg",
                "total_streams" => 2,
                "total_viewers" => 600,
                "average_viewers" => 300,
                "top_streamer" => [
                    "user_id" => "u2",
                    "user_name" => "Ibai",
                    "viewer_count" => 500,
                ],
            ],
        ]);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenLimitBelowOneReturns400(): void
    {
        $response = $this->call('GET', '/analytics/games?limit=0');

        $this->assertEquals(400, $response->status());
        $this->seeJsonEquals(['error' => 'Invalid limit parameter. Must be between 1 and 3.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenLimitAboveThreeReturns400(): void
    {
        $response = $this->call('GET', '/analytics/games?limit=4');

        $this->assertEquals(400, $response->status());
        $this->seeJsonEquals(['error' => 'Invalid limit parameter. Must be between 1 and 3.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenServiceFailsReturns500(): void
    {
        $mockRepo = Mockery::mock(TwitchRepository::class);
        $mockRepo->shouldReceive('getTopGames')->andThrow(new Exception("Error from Twitch API"));

        $this->app->instance(TwitchRepository::class, $mockRepo);

        $response = $this->call('GET', '/analytics/games?limit=2');

        $this->assertEquals(500, $response->status());
        $this->seeJsonEquals(['error' => 'Internal server error.']);
    }
}
