<?php
require_once(dirname(__FILE__) . "/../db.php");

function register($email) {
    $connection = getConnection();
    if (!$connection) return "error 500"; //respuesta 500

    //respuesta 409
    $checkQuery = "SELECT email FROM usuarios WHERE email = ?";
    $stmtCheck = mysqli_prepare($connection, $checkQuery);
    mysqli_stmt_bind_param($stmtCheck, 's', $email);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_store_result($stmtCheck);
    if (mysqli_stmt_num_rows($stmtCheck) > 0) {
        return "error 409"; 
    }
    mysqli_stmt_close($stmtCheck);

    //respuesta 201
    $api_key = bin2hex(random_bytes(16));
    $query = "INSERT INTO usuarios (email, api_key, jwt) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $api_key);
    
    if (mysqli_stmt_execute($stmt)) {
        return $api_key;
    }
    return "error: 500"; //respuesta 500 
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

function token($email, $api_key) {
    $connection = getConnection();
    if (!$connection) return "error_db";

    $query = "SELECT * FROM usuarios WHERE email = ? AND api_key = ?";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $api_key);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $usuario = mysqli_fetch_assoc($result);
        return generar_jwt($usuario['email']); 
    }
    return "unauthorized";
}
