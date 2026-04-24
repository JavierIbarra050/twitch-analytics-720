<?php

namespace Tests\Unit;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Src\Infrastructure\TwitchRepositoryAPI;
use Tests\TestCase;

class TwitchRepositoryAPITest extends TestCase
{
    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    protected function setUp(): void
    {
        parent::setUp();

        putenv("TWITCH_CLIENT_ID=fake_twitch_client_id");
        putenv("TWITCH_CLIENT_SECRET=fake_twitch_client_secret");

        Cache::flush();
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidQueryReturnsCategories(): void
    {
        Http::fake([
            'https://id.twitch.tv/oauth2/token' => Http::response([
                'access_token' => 'fake_token',
                'expires_in' => 3600,
            ], 200),

            'https://api.twitch.tv/helix/search/categories*' => Http::response([
                'data' => [
                    [
                        'id' => '21779',
                        'name' => 'League of Legends',
                        'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/21779-{width}x{height}.jpg',
                    ],
                ],
            ], 200),
        ]);
        $repo = new TwitchRepositoryAPI();
        $result = $repo->searchCategories('league');

        $this->assertCount(1, $result);
        $this->assertEquals('League of Legends', $result[0]['name']);
        $this->assertEquals('21779', $result[0]['id']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function ifTokenIsCachedDoesNotCallTwitchAPI(): void
    {
        Cache::put("twitch_app_token", "fake_token", 3600);
        Http::fake([
            'https://api.twitch.tv/helix/search/categories*' => Http::response([
                'data' => [],
            ], 200),
        ]);

        $repo = new TwitchRepositoryAPI();
        $result = $repo->searchCategories('league');

        $this->assertCount(0, $result);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenTwitchReturnsInvalidJSonThrowsException(): void
    {
        Http::fake([
            'https://id.twitch.tv/oauth2/token' => Http::response([
                'access_token' => 'un_token_falso_inventado',
                //without expires_in
            ], 200),
        ]);

        $repo = new TwitchRepositoryAPI();

        $this->expectException(Exception::class);

        $repo->searchCategories("league");
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenTwitchAPIFailsThrowsException(): void
    {
        Http::fake([
            'https://id.twitch.tv/oauth2/token' => Http::response([
                'access_token' => 'un_token_falso_inventado',
                'expires_in' => 3600,
            ], 200),

            'https://api.twitch.tv/helix/search/categories*' => Http::response('Bad Request', 400),
        ]);

        $repo = new TwitchRepositoryAPI();

        $this->expectException(Exception::class);

        $repo->searchCategories("league");
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenTwitchAPIReturnsNoDataReturnsEmptyArray(): void
    {
        Http::fake([
            'https://id.twitch.tv/oauth2/token' => Http::response([
                'access_token' => 'fake_token',
                'expires_in' => 3600,
            ], 200),

            'https://api.twitch.tv/helix/search/categories*' => Http::response([
                'data' => [],
            ], 200),
        ]);

        $repo = new TwitchRepositoryAPI();

        $result = $repo->searchCategories('league');

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidQueryReturnsTopFirstGames(): void
    {
        $this->markTestIncomplete();

        Http::fake([
            'https://id.twitch.tv/oauth2/token' => Http::response([
                'access_token' => 'fake_token',
                'expires_in' => 3600,
            ], 200),

            'https://api.twitch.tv/helix/games/top?first*' => Http::response([
                'data' => [
                    [
                        'id' => '509658',
                        'name' => 'Just Chatting',
                        'box_art_url' => 'https://static-cdn.jtvnw.net/ttv-boxart/509658-{width}x{height}.jpg',
                        'igdb_id' => '',

                    ],
                ],
            ], 200),
        ]);
        $repo = new TwitchRepositoryAPI();
        $result = $repo->getTopGames(1);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertEquals('509658', $result[0]['id']);
        $this->assertEquals('Just Chatting', $result[0]['name']);
    }
}
