<?php
    require_once(dirname(__FILE__) . "/twitch_service.php");

    function obtenerTopJuegosConEstadisticas($limit) {

        $token = obtenerTokenTwitch();
        if (!$token) return null;

        $clientId = getenv('TWITCH_ID_CLIENTE')
            ?: "lmghzj3zy6o8ad4jxwlvx5i0eka1ob";
            

        $resJuegos = obtenerJuegosTop($limit, $token, $clientId);
        if (!isset($resJuegos['data'])) return null;

        $juegos = $resJuegos['data'];
        $juegosId = array_column($juegos, 'id');

        $resStreams = obtenerStreamsPorJuegos($juegosId, $token, $clientId);
        $streams = $resStreams['data'] ?? [];

        $streamsPorJuego = agruparStreamsPorJuego($streams);

        $resultado = [];

        foreach ($juegos as $juego) {
            $streams = $streamsPorJuego[$juego['id']] ?? [];
            $resultado[] = calcularEstadisticasJuego($juego, $streams);
        }

        return $resultado;
    }


    /* Función para gestionar las URLs de las peticiones a Twitch */
    function twitchRequest($url, $token, $clientId) {
        $ch = curl_init($url);

        /* Headers */
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $token",
                "Client-Id: $clientId"
            ]
        ]);

        $respuesta = curl_exec($ch);

        if ($respuesta === false) {
            return null;
        }

        return json_decode($respuesta, true);
    }


    function obtenerJuegosTop($limit, $token, $clientId) {
        $url = "https://api.twitch.tv/helix/games/top?first=$limit";
        return twitchRequest($url, $token, $clientId);
    }

    function obtenerStreamsPorJuegos($juegosId, $token, $clientId) {
        $query = http_build_query(['game_id' => $juegosId]) . "&first=100";
        $url = "https://api.twitch.tv/helix/streams?$query";

        return twitchRequest($url, $token, $clientId);
    }



    function agruparStreamsPorJuego($streams) {
        $resultado = [];

        foreach ($streams as $s) {
            $resultado[$s['game_id']][] = $s;
        }

        return $resultado;
    }

    function calcularEstadisticasJuego($juego, $streamsDelJuego) {

        $totalStreams = count($streamsDelJuego);

        if ($totalStreams === 0) {
            return [
                "id" => $juego['id'],
                "name" => $juego['name'],
                "box_art_url" => ajustarBoxArt($juego['box_art_url']),
                "total_streams" => 0,
                "total_viewers" => 0,
                "average_viewers" => 0,
                "top_streamer" => null
            ];
        }

        $totalViewers = 0;
        $topStream = null;

        foreach ($streamsDelJuego as $s) {
            $totalViewers += $s['viewer_count'];

            if ($topStream === null ||
                $s['viewer_count'] > $topStream['viewer_count']) {
                $topStream = $s;
            }
        }

        return [
            "id" => $juego['id'],
            "name" => $juego['name'],
            "box_art_url" => ajustarBoxArt($juego['box_art_url']),
            "total_streams" => $totalStreams,
            "total_viewers" => $totalViewers,
            "average_viewers" => round($totalViewers / $totalStreams),
            "top_streamer" => [
                "user_id" => $topStream['user_id'],
                "user_name" => $topStream['user_name'],
                "viewer_count" => $topStream['viewer_count']
            ]
        ];
    }

    function ajustarBoxArt($url) {
        return str_replace(['{width}', '{height}'], ['285', '380'], $url);
    }

?>