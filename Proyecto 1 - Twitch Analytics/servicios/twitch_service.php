<?php

    /*
        Credenciales del servicio de la API de twitch:

        $TWITCH_ID_CLIENTE = "lmghzj3zy6o8ad4jxwlvx5i0eka1ob";
        $TWITCH_SECRETO_CLIENTE = "x13jy4lywg9blopbwac94rxo2cug4n";
    */

    function obtenerTokenTwitch() {
        static $token = null;

        /* 
            Solicitamos las credenciales. 
            Por si acaso falla, se dejan aqui por ahora.
            Mas adelante cuando funcione se quitaran de aqui
        */

        
        $client_id = getenv('TWITCH_ID_CLIENTE') ?: "lmghzj3zy6o8ad4jxwlvx5i0eka1ob";
        $client_secret = getenv('TWITCH_CLIENT_SECRET ') ?: "x13jy4lywg9blopbwac94rxo2cug4n";   
        
        if($token != null) return $token;

        /* Solicitamos a Twitch el token para maniobrar */
        $url = "https://id.twitch.tv/oauth2/token";
        $data = [
            'client_id' => $client_id,
            'client_secret' => $client_secret,
            'grant_type' => 'client_credentials'
        ];

        /* Iniciamos la conexion */
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        /* Guardamos la respuesta de Twitch */
        $respuesta = curl_exec($ch);
        $data = json_decode($respuesta, true);
        curl_close($ch);

        if ($respuesta !== 200) {
            error_log("Error de Twitch: " . $respuesta);
            return null;
        }

        /* Devolvemos el token, si esta vacio se devuelve null */
        $token = $data['access_token'] ?? null;
        return $token;
    }
        

    function buscarCategoria($query){
        $clientId = getenv('TWITCH_ID_CLIENTE') ?: "lmghzj3zy6o8ad4jxwlvx5i0eka1ob";

        $token = obtenerTokenTwitch();

        if (!$token) return [];

        /*  Base de la URL de la api.
            El '.' concatena la variable $query a la URL.
            urlencode() se encarga de codificar caracteres especiales en la query.
        */

        $url = "https://api.twitch.tv/helix/search/categories?query=" . urlencode($query); 

        /* Inicializa la llamada cURL */
        $ch = curl_init($url);

        /* Cuando se recibe la respuesta, se guarda en una variable */
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        /* Agrega los headers necesarios para la autenticacion */
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Client-ID: $clientId",
            "Authorization: Bearer $token"
        ]);

        /* Ejecuta la llamada y guarda la respuesta */
        $respuesta = curl_exec($ch);

        /* Decodifica la respuesta JSON */
        $data = json_decode($respuesta, true);
        curl_close($ch);

        $categorias = [];
        if (isset($data['data'])) {
            foreach ($data['data'] as $item) {
                $categorias[] = [
                    /* Nos quedamos con solo el id y el nombre de las categorias */
                    "id" => $item['id'],
                    "name" => $item['name'],

                    // Cambiamos el tamaño al pedido 285x380
                    "box_art_url" => str_replace(['{width}', '{height}'], ['285', '380'], $item['box_art_url'])
                ];
            }
        }

        return $categorias;

    }