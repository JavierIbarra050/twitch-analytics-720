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
        if (Cache::has("twitch_app_token")) {
            return Cache::get("twitch_app_token");
        }

        $response = Http::asForm()->post('https://id.twitch.tv/oauth2/token', [
            "grant_type" => "client_credentials",
            "client_id" => $this->clientId,
            "client_secret" => $this->clientSecret,
        ]);
        if ($response->failed()) {
            throw new Exception("Error al obtener token " . $response->body());
        }

        $data = $response->json();
        $token = $data['access_token'];
        $expiresIn = $data["expires_in"] - 200;

        Cache::put("twitch_app_token", $token, $expiresIn);
        return $token;
    }
    public function searchCategories(string $query): array
    {
        $token = $this->getAppToken();

        $response = Http::withHeaders([
            'Client-ID' => $this->clientId,
            'Authorization' => 'Bearer ' . $token,
        ])->get("https://api.twitch.tv/helix/search/categories", ['query' => $query]);

        if ($response->failed()) {
            throw new Exception("Error al buscar categorías" . $response->body());
        }

        return $response->json()['data'] ?? [];
    }
}
