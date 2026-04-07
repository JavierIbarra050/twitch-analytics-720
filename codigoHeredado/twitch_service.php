<?php
    require_once(dirname(__FILE__) . "/../db.php");


    /**
     * Recupera el token y su fecha de la BDD
     */
    function recuperarTokenDB(mysqli $connection): ?array {
        $query = "SELECT token, fecha_token FROM admin LIMIT 1";       
        $stmt = mysqli_prepare($connection, $query);
        
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $token, $fecha);
        
        if (mysqli_stmt_fetch($stmt)) {
            mysqli_stmt_close($stmt); 

            return [
                'token' => $token,
                'expira' => $fecha
            ];
        }
        return null;
    }

    /**
     * Comprueba si la fecha actual ha superado la fecha de expiración
     */
    function haExpirado(string $fechaExpiracion): bool {
        $expira = new DateTime($fechaExpiracion);
        $ahora = new DateTime();
        return $ahora >= $expira; 
    }

    /**
     * Solicita a Twitch y guarda en DB
     */
    function registrarTokenNuevo(mysqli $connection): ?string {
        $token = solicitarTokenNuevo();
        if ($token) {
            actualizarTokenBD($connection, $token);
            return $token;
        }
        return null;
    }

    function solicitarTokenNuevo(): ?string {
        $client_id = getenv('TWITCH_ID_CLIENTE') ?: "lmghzj3zy6o8ad4jxwlvx5i0eka1ob";
        $client_secret = getenv('TWITCH_CLIENT_SECRET') ?: "x13jy4lywg9blopbwac94rxo2cug4n";        

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://id.twitch.tv/oauth2/token");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'client_id' => $client_id,
            'client_secret' => $client_secret,
            'grant_type' => 'client_credentials'
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $respuesta = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); 

        $data = json_decode($respuesta, true);

        if ($http_code !== 200 || !isset($data['access_token'])) {
            return null;
        }

        return $data['access_token'];
    }

    function actualizarTokenBD(mysqli $connection, string $token): bool {
        $fecha = new DateTime(); 
        $fecha->modify('+4 hours'); 
        $fechaFinal = $fecha->format('Y-m-d H:i:s');

        $query = "INSERT INTO admin (token, fecha_token) VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE token = VALUES(token), fecha_token = VALUES(fecha_token)";
        
        $stmt = mysqli_prepare($connection, $query);
        if (!$stmt) return false;

        mysqli_stmt_bind_param($stmt, 'ss', $token, $fechaFinal);
        $exito = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $exito;
    }

    function obtenerTokenTwitch(): string {
        $connection = getConnection();
        if (!$connection) return "e500"; 

        $credenciales = recuperarTokenDB($connection);

        if ($credenciales !== null) {
            if (!haExpirado($credenciales['expira'])) {
                return $credenciales['token'];
            }
        }

        $nuevoToken = registrarTokenNuevo($connection);
        return $nuevoToken ?: "e500";
    }
?>

