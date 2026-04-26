<?php

namespace Tests\Unit\Games;

use App\Exceptions\BadRequestException;
use Mockery;
use Src\Application\AnalyticsGamesService;
use Src\Domain\Repositories\TwitchRepository;
use Tests\TestCase;

class AnalyticsGamesServiceTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidLimitCalculatesCorrectStatistics(): void
    {
        $twitchRepositoryMock = Mockery::mock(TwitchRepository::class);

        $twitchRepositoryMock->shouldReceive("getTopGames")
            ->with(2)->once()
            ->andReturn([
                [
                    'id' => '1',
                    'name' => 'Super Mario',
                    'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/1-{width}x{height}.jpg',
                ],
                [
                    'id' => '2',
                    'name' => 'Zelda',
                    'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/2-{width}x{height}.jpg',
                ],
            ]);

        $twitchRepositoryMock->shouldReceive("getStreamsByGameIds")
            ->with(['1', '2'])->once()
            ->andReturn([
                ['game_id' => '1', 'user_id' => 'u1', 'user_name' => 'MarioFan', 'viewer_count' => 100],
                ['game_id' => '1', 'user_id' => 'u2', 'user_name' => 'Ibai', 'viewer_count' => 500],
                ['game_id' => '2', 'user_id' => 'u3', 'user_name' => 'LinkPlayer', 'viewer_count' => 1000],
            ]);

        $service = new AnalyticsGamesService($twitchRepositoryMock);

        $result = $service->getGames(2);

        $expected = [
            [
                'id' => '1',
                'name' => 'Super Mario',
                'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/1-285x380.jpg',
                'total_streams' => 2,
                'total_viewers' => 600,
                'average_viewers' => 300,
                'top_streamer' => [
                    'user_id' => 'u2',
                    'user_name' => 'Ibai',
                    'viewer_count' => 500,
                ],
            ],
            [
                'id' => '2',
                'name' => 'Zelda',
                'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/2-285x380.jpg',
                'total_streams' => 1,
                'total_viewers' => 1000,
                'average_viewers' => 1000,
                'top_streamer' => [
                    'user_id' => 'u3',
                    'user_name' => 'LinkPlayer',
                    'viewer_count' => 1000,
                ],
            ],
        ];

        $this->assertEquals($expected, $result);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenLimitBelowOneThrowsBadRequestException(): void
    {
        $twitchRepositoryMock = Mockery::mock(TwitchRepository::class);
        $service = new AnalyticsGamesService($twitchRepositoryMock);

        $this->expectException(BadRequestException::class);

        $service->getGames(0);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenLimitAboveThreeThrowsBadRequestException(): void
    {
        $twitchRepositoryMock = Mockery::mock(TwitchRepository::class);
        $service = new AnalyticsGamesService($twitchRepositoryMock);

        $this->expectException(BadRequestException::class);

        $service->getGames(4);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenGameWithNoStreamsReturnsAnalyticsWithZeros(): void
    {
        $twitchRepositoryMock = Mockery::mock(TwitchRepository::class);

        $twitchRepositoryMock->shouldReceive("getTopGames")
            ->with(1)->once()
            ->andReturn([
                [
                    'id' => '123',
                    'name' => 'Dead Game',
                    'box_art_url' => 'https://static-cdn.jtvnw.net/123-{width}x{height}.jpg',
                ],
            ]);

        $twitchRepositoryMock->shouldReceive("getStreamsByGameIds")
            ->with(['123'])->once()
            ->andReturn([]);

        $service = new AnalyticsGamesService($twitchRepositoryMock);

        $result = $service->getGames(1);

        $expected = [
            [
                'id' => '123',
                'name' => 'Dead Game',
                'box_art_url' => 'https://static-cdn.jtvnw.net/123-285x380.jpg',
                'total_streams' => 0,
                'total_viewers' => 0,
                'average_viewers' => 0,
                'top_streamer' => null,
            ],
        ];

        $this->assertEquals($expected, $result);
    }
}
