<?php

namespace Src\Infrastructure;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Src\Domain\Repositories\TwitchRepository;

class TwitchRepositoryAPI implements TwitchRepository
{
    private string $clientId;
    private string $clientSecret;
    private int $lastExpiresIn = 3600;

    public function __construct()
    {
        $this->clientId = env("TWITCH_CLIENT_ID");
        $this->clientSecret = env("TWITCH_CLIENT_SECRET");
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    private function getAppToken(): string
    {
        return Cache::remember('twitch_app_token', $this->lastExpiresIn, function () {
            $response = Http::post('https://id.twitch.tv/oauth2/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ]);
            if ($response->failed()) {
                throw new Exception("Error al obtener token" . $response->body());
            }

            $data = $response->json();
            $this->lastExpiresIn = $data['expires_in'] - 200;

            return $data['access_token'];
        });
    }
    public function searchCategories(string $query): array
    {
        // TODO: Implement searchCategories() method.
        return [];
    }
}
