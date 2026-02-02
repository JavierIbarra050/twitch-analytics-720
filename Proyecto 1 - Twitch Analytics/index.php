<?php
    require_once(dirname(__FILE__) . "/dao/user_dao.php");
    require_once(dirname(__FILE__) . "/servicios/twitch_service.php");

    header('Content-Type: application/json');


    /*
        Guardamos en $method el request del cliente (GET, POST)
        Guardamos en $path la URI del cliente
    */
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    switch ($path) {
        case '/register':
            if ($method === 'POST') {
                ejecutarRegistro();
            } else {
                responderError(405, "Método no permitido");
            }
            break;

        case '/token':
            if ($method === 'POST') {
                ejecutarLogin();
            } else {
                responderError(405, "Método no permitido");
            }
            break;

        case '/analytics/search':
            if ($method === 'GET') {
                /* Pendiente de hacer: Validar el JWT */
                //$usuario = validarJWT(); 
                
                $query = $_GET['query'] ?? null;

                if ($query !== null) {
                    responderError(400, "Query vacia o invalida");
                } else {
                    $resultado = buscarCategoria($query);
                }
            } else {
                responderError(405, "Método no permitido");

            }
            break;

        default:
            responderError(404, "Endpoint no encontrado");
            break;
    }

    /*
        Funcion previa para validar el registro.
        Revisa los datos que envia el usuario.
        Si fueran correctos, llama a la funcion register del archivo user_dao.php
    */

    function ejecutarRegistro() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!isset($data['email'])) {
            responderError(400, "Invalid or missing 'email' parameter."); 
            return;
        }

        $apiKey = register($data['email']); 

        http_response_code(201); 
        echo json_encode([
            "email" => $data['email'],
            "api_key" => $apiKey
        ]);
    }

    /*
        Funcion previa para validar el login.
        Revisa los datos que envia el usuario.
        Si fueran correctos, llama a la funcion token del archivo user_dao.php
    */
    function ejecutarLogin() {
        // Leer el body JSON
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!isset($data['email']) || !isset($data['api_key'])) {
            responderError(400, "Invalid or missing 'email' or 'api_key' parameter.");
            return;
        }

        $resultado = token($data['email'], $data['api_key']);

        if (is_array($resultado)) {
            echo json_encode($resultado);
        } else {
            responderError(401, "Unauthorized: " . $resultado);
        }
    }

    function responderError($code, $message) {
        http_response_code($code); 
        echo json_encode(["error" => $message]); 
    }
        
