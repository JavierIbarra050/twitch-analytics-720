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
        $clientId = env("TWITCH_CLIENT_ID");
        if (!is_string($clientId) || $clientId === '') {
            throw new Exception('Falta la variable de entorno TWITCH_CLIENT_ID');
        }

        $clientSecret = env("TWITCH_CLIENT_SECRET");
        if (!is_string($clientSecret) || $clientSecret === '') {
            throw new Exception('Falta la variable de entorno TWITCH_CLIENT_SECRET');
        }

        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    private function getAppToken(): string
    {
        $cachedToken = Cache::get("twitch_app_token");
        if ($cachedToken !== null) {
            return $cachedToken;
        }

        $response = Http::asForm()->post('https://id.twitch.tv/oauth2/token', [
            "grant_type" => "client_credentials",
            "client_id" => $this->clientId,
            "client_secret" => $this->clientSecret,
        ]);
        if ($response->failed()) {
            throw new Exception("Error al obtener token "
                . $response->body());
        }

        $data = $response->json();
        if (
            !is_array($data)
            || !isset($data['access_token'], $data['expires_in'])
            || !is_string($data['access_token'])
            || !is_numeric($data['expires_in'])
        ) {
            throw new Exception("Respuesta inválida al obtener token " . $response->body());
        }

        $token = $data['access_token'];
        $expiresIn = max(1, ((int) $data["expires_in"]) - 200);

        Cache::put("twitch_app_token", $token, $expiresIn);
        return $token;
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function searchCategories(string $query): array
    {
        $token = $this->getAppToken();

        $response = Http::withHeaders([
            'Client-ID' => $this->clientId,
            'Authorization' => 'Bearer '
                . $token,
        ])->get("https://api.twitch.tv/helix/search/categories", ['query' => $query]);

        if ($response->failed()) {
            throw new Exception("Error al buscar categorías " . $response->body());
        }

        $data = $response->json();
        if (!is_array($data) || !isset($data['data']) || !is_array($data['data'])) {
            return [];
        }

        return $data['data'];
    }
}
