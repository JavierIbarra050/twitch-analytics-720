<?php
    require_once(dirname(__FILE__) . "/dao/user_dao.php");
    require_once(dirname(path: __FILE__) . "/servicios/twitch_service.php");
    require_once(dirname(path: __FILE__) . "/servicios/gameAnalytics.php");

    header('Content-Type: application/json');

    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = str_replace('/index.php', '', $path);


    if($method === 'POST'){
        if($path === '/register') {
            completarRegistro();
        }else if($path === '/token'){
            completarToken();
        }else{
            responderError(404, 'Metodo no valido');
        }
    }else if ($method === 'GET') {
        if ($path === '/analytics/search') {
            completarBusquedaNombre(); 
        }else if($path === "/analytics/games"){
            completarTopJuegos();
        }else {
            responderError(404, 'Metodo no valido');
        }
    
    }else {
        responderError(404, 'Ruta no encontrada');
    }

    function completarRegistro() {

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if ($data == null || !isset($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) { 
            responderError(400, "error: Invalid or missing 'email' parameter."); 
            return;
        }

        $apiKey = register($data['email']); 

        if($apiKey === "e401"){
            responderError(409, "error: Invalid credentials."); 
        }
        elseif($apiKey === "e500"){
            responderError(500, "error: Internal server error");
        }
        else{
            http_response_code(201);

            echo json_encode([
                "email" => $data['email'],
                "api_key" => $apiKey
            ]);
        }
    }

    function completarToken() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!isset($data['email']) || !isset($data['api_key'])) {
            responderError(400, "Invalid or missing 'email' or 'api_key' parameter.");
            return;
        }

        $resultado = token($data['email'], $data['api_key']);

        if ($resultado === "e500") {
            responderError(500, "error: Internal server error.");
        } elseif($resultado === "e409") {
            responderError(409, "error: Email already registered.");
        }else{
            http_response_code(200);
            echo json_encode([
                "token" => $resultado,
                "expires_in" => 259200
            ]);
        }
    }


    function completarBusquedaNombre(){

        validarJWTHeader();

        if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
            responderError(400, "Invalid or missing 'query' parameter.");
            return;
        }

        $url = "https://api.twitch.tv/helix/search/categories?query=" . urlencode($_GET['query']); 
        $resultado = realizarLLamadaTwitch($url);

        if($resultado === "e500"){
            responderError(500, "error: Internal server error");
            return;
        }

        $respuestaFinal = [];

        if (isset($resultado['data']) && is_array($resultado['data'])) {
            foreach ($resultado['data'] as $item) {

                $urlImagen = preg_replace('/(\{width\}x\{height\}|\d+x\d+)/', '285x380', $item['box_art_url']);

                $respuestaFinal[] = [
                    "id" => $item['id'],
                    "name" => $item['name'],
                    "box_art_url" => $urlImagen
                ];
            }

        }

        http_response_code(200);
        echo json_encode($respuestaFinal);
        exit;
    }

    function completarTopJuegos() {

        validarJWTHeader();

        if (!isset($_GET['limit'])) {
            responderError(400, "Invalid 'limit' parameter. Must be between 1 and 3.");
        }

        $limit = intval($_GET['limit']);

        if ($limit < 1 || $limit > 3) {
            responderError(400, "Invalid 'limit' parameter. Must be between 1 and 3.");
        }


        $resultado = obtenerTopJuegosConEstadisticas($limit);

        if ($resultado === null) {
            responderError(500, "Internal server error.");
        }

        http_response_code(200);
        echo json_encode($resultado);
    }



    function validarJWTHeader() {

        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            responderError(401, "Unauthorized. Token is missing.");
        }

        if (!preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            responderError(401, "Unauthorized. Invalid token format.");
        }

        $jwt = $matches[1];
        

        if (!validarJWT($jwt)) {
            responderError(401, "Unauthorized. Token is invalid or has expired.");
        }
    }



    function responderError($code, $message) {
        http_response_code($code);

        echo json_encode([
            "error" => $message
        ]);

        exit;
    }

    function validarJWT($jwt) {
        $connection = getConnection();
        if (!$connection) return "e500"; 

        $query = "SELECT token FROM usuarios WHERE token = ?";
        $stmt = mysqli_prepare($connection, $query);

        mysqli_stmt_bind_param($stmt, 's', $jwt);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if($result && mysqli_num_rows($result) > 0){
            return true;
        }
        return false;
    }
?>

        
