<?php
require_once(dirname(__FILE__) . "/../db.php");

/*
    Registra un nuevo usuario en la base de datos.
    Genera una API key unica para el usuario.
    Devuelve la API key o un mensaje de error.
*/

function register($email) {
    /* Consigue la conexion a la base de datos */
    $connection = getConnection();
    if (!$connection) return "error_db";

    /* Genera una API key unica */
    $api_key = bin2hex(string: random_bytes(16));
    
    /* Inserta el nuevo usuario en la base de datos */
    $query = "INSERT INTO usuarios (email, api_key, jwt) VALUES (?, ?, '')";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $api_key);
    
    /* Ejecuta la insercion y devuelve la API key o un error */
    if (mysqli_stmt_execute($stmt)) {
        return $api_key;
    }
    return "error_insert";
}

function generar_jwt($email) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $expires_in = 259200; // 3 días
    $payload = json_encode([
        'email' => $email,
        'exp' => time() + $expires_in
    ]);

    $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

    // Usa el secreto de la variable de entorno que configuraste en Railway
    $secret = getenv('JWT_SECRET') ?: "8f4b9c2a7e1d5f0b3a6c9d8e7f1a2b5c4d0e9f8a7b6c5d4e3f2a1b0c9d8e7f6"; 
    $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $secret, true);
    $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

    return [
        "token" => $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature,
        "expires_in" => $expires_in
    ];
}

/*
    Verifica las credenciales del usuario y genera un token JWT.
    Devuelve el token o un mensaje de error.
*/
function token($email, $api_key) {
    /* Consigue la conexion a la base de datos */
    $connection = getConnection();
    if (!$connection) return "error_db";

    /* Verifica las credenciales del usuario */
    $query = "SELECT * FROM usuarios WHERE email = ? AND api_key = ?";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $api_key);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    /* Si existen las credenciales, genera y devuelve el token JWT */
    if ($result && mysqli_num_rows($result) > 0) {
        $usuario = mysqli_fetch_assoc($result);
        return "123456789abcdefghijklmnopqrstuv";       //Por ahora solo retorno un string fijo
        //return generar_jwt($usuario['email']);        //Pendiente de habilitar el jwt
    }
    return "unauthorized";
}

?>