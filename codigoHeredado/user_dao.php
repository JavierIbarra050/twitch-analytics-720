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
        if (!$connection) return "e500"; 

        /* Se define la query para la BDD */
        $checkQuery = "SELECT email FROM usuarios WHERE email = ?";

        $stmtCheck = mysqli_prepare($connection, $checkQuery);
        mysqli_stmt_bind_param($stmtCheck, 's', $email);

        mysqli_stmt_execute($stmtCheck);
        mysqli_stmt_store_result($stmtCheck);

        /* Miramos si ya existe el email en la BDD */
        if (mysqli_stmt_num_rows($stmtCheck) > 0) {
            return "e401"; 
        }


        mysqli_stmt_close($stmtCheck);

        /* Genera una API key unica */
        $api_key = bin2hex(string: random_bytes(16));
        
        /* Inserta el nuevo usuario en la base de datos */
        $query = "INSERT INTO usuarios (email, api_key, token) VALUES (?, ?, null)";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $email, $api_key);
        
        /* Ejecuta la insercion y devuelve la API key o un error */
        if (mysqli_stmt_execute($stmt)) {
            return $api_key;
        }
        return "e500";
    }


    /*
        Verifica las credenciales del usuario y genera un token JWT.
        Devuelve el token o un mensaje de error.
    */
    function token($email, $api_key) {
        $connection = getConnection();
        if (!$connection) return "e500";

        $query = "SELECT id FROM usuarios WHERE email = ? AND api_key = ?";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $email, $api_key);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $usuario = mysqli_fetch_assoc($result);
            $id_usuario = $usuario['id']; 
            
            $token = bin2hex(random_bytes(16));
            $fecha = new DateTime(); 
            $fecha->modify('+3 days');
            $fecha_final = $fecha->format('Y-m-d H:i:s');

            $updateQuery = "UPDATE usuarios SET token = ?, fecha_token = ? WHERE id = ?";
            $updateStmt = mysqli_prepare($connection, $updateQuery);
            mysqli_stmt_bind_param($updateStmt, 'ssi', $token, $fecha_final, $id_usuario);
            
            if (mysqli_stmt_execute($updateStmt)) {
                return $token; // Devolvemos el token si todo salió bien
            } else {
                return "e500"; // Error al actualizar
            }

        } else {
            return "e401"; // Credenciales incorrectas
        }
    }

    function realizarLlamadaTwitch($url){
        $clientId = "lmghzj3zy6o8ad4jxwlvx5i0eka1ob";
        $token = obtenerTokenTwitch();
        if($token == "e500"){
            return $token;
        }

        $headers = [
            "Client-Id: $clientId",
            "Authorization: Bearer $token"
        ];
        
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); 

        if($http_code == 200){
            return json_decode($response, true);
        }
        
        return "e500";
    }


?>