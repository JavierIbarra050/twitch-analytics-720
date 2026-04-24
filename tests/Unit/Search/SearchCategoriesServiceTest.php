<?php

namespace Tests\Unit\Search;

use Mockery;
use Src\Application\SearchCategoriesService;
use Src\Domain\Repositories\TwitchRepository;
use Tests\TestCase;

class SearchCategoriesServiceTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidQueryReturnsFormattedCategoriesWithDefaultDimensions(): void
    {
        $twitchRepositoryMock = Mockery::mock(TwitchRepository::class);

        $twitchRepositoryMock->shouldReceive("searchCategories")
            ->with("mario")->once()
            ->andReturn([
                [
                    'id' => '123',
                    'name' => 'Super Mario',
                    'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/123-{width}x{height}.jpg',
                ],
            ]);

        $service = new SearchCategoriesService($twitchRepositoryMock);

        $result = $service->search("mario");

        $expected = [
            [
                'id' => '123',
                'name' => 'Super Mario',
                'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/123-285x380.jpg',
            ],
        ];

        $this->assertEquals($expected, $result);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidQueryReturnsFormattedCategoriesWithCustomsDimensions(): void
    {
        $twitchRepositoryMock = Mockery::mock(TwitchRepository::class);

        $twitchRepositoryMock->shouldReceive("searchCategories")
            ->with("mario")->once()
            ->andReturn([
                [
                    'id' => '123',
                    'name' => 'Super Mario',
                    'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/123-{width}x{height}.jpg',
                ],
            ]);

        $service = new SearchCategoriesService($twitchRepositoryMock);

        $result = $service->search("mario", "500", "600");

        $expected = [
            [
                'id' => '123',
                'name' => 'Super Mario',
                'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/123-285x380.jpg',
            ],
        ];

        $this->assertEquals($expected, $result);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenQueryWithNoResultsReturnsEmptyArray(): void
    {
        $twitchRepositoryMock = Mockery::mock(TwitchRepository::class);

        $twitchRepositoryMock->shouldReceive("searchCategories")
            ->with("unknown")->once()
            ->andReturn([]);

        $service = new SearchCategoriesService($twitchRepositoryMock);

        $result = $service->search("unknown");

        $this->assertEmpty($result);
        $this->assertIsArray($result);
    }
}
