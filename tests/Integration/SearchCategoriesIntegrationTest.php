<?php

namespace Integration;

use Exception;
use Laravel\Lumen\Testing\WithoutMiddleware;
use Mockery;
use Src\Domain\Repositories\TwitchRepository;
use Tests\TestCase;

class SearchCategoriesIntegrationTest extends TestCase
{
    use WithoutMiddleware;

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenGameNameNotFoundReturns200WithoutResults(): void
    {
        $mockRepo = Mockery::mock(TwitchRepository::class);
        $mockRepo->shouldReceive('searchCategories')->once()->with('fake-game-name')
            ->andReturn([]);
        $this->app->instance(TwitchRepository::class, $mockRepo);

        $response = $this->call('GET', '/analytics/search?query=fake-game-name');
        $this->assertEquals(200, $response->status());
        $this->assertEmpty($response->json());
    }
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidQueryReturns200(): void
    {
        $mockRepo = Mockery::mock(TwitchRepository::class);
        $mockRepo->shouldReceive('searchCategories')->once()->with('league')
            ->andReturn(
                [
                    [
                        "id" => "21779",
                        "name" => "League of Legends",
                        "box_art_url" => "https://static-cdn.jtvnw.net/ttv-boxart/21779-{width}x{height}.jpg",
                    ],
                    [
                        "id" => "498566",
                        "name" => "League of Legends: Wild Rift",
                        "box_art_url" => "https://static-cdn.jtvnw.net/ttv-boxart/498566-{width}x{height}.jpg",
                    ],
                    [
                        "id" => "2748",
                        "name" => "League of Legends: Teamfight Tactics",
                        "box_art_url" => "https://static-cdn.jtvnw.net/ttv-boxart/2748-{width}x{height}.jpg",
                    ],
                ]
            );
        $this->app->instance(TwitchRepository::class, $mockRepo);

        $response = $this->call('GET', '/analytics/search?query=league');

        $this->assertEquals(200, $response->status());
        $this->seeJsonEquals([
            [
                "id" => "21779",
                "name" => "League of Legends",
                "box_art_url" => "https://static-cdn.jtvnw.net/ttv-boxart/21779-285x380.jpg",
            ],
            [
                "id" => "498566",
                "name" => "League of Legends: Wild Rift",
                "box_art_url" => "https://static-cdn.jtvnw.net/ttv-boxart/498566-285x380.jpg",
            ],
            [
                "id" => "2748",
                "name" => "League of Legends: Teamfight Tactics",
                "box_art_url" => "https://static-cdn.jtvnw.net/ttv-boxart/2748-285x380.jpg",
            ],
        ]);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenMissingQueryReturns400(): void
    {
        $response = $this->call('GET', '/analytics/search');

        $this->assertEquals(400, $response->status());
        $this->seeJsonEquals(['error' => 'Invalid or missing "query" parameter.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenServiceFailsReturns500(): void
    {
        $mockRepo = Mockery::mock(TwitchRepository::class);
        $mockRepo->shouldReceive('searchCategories')->andThrow(new Exception("Error from Twitch API"));

        $this->app->instance(TwitchRepository::class, $mockRepo);

        $response = $this->call('GET', '/analytics/search?query=gaming');

        $this->assertEquals(500, $response->status());
        $this->seeJsonEquals(['error' => 'Internal server error.']);
    }
}
