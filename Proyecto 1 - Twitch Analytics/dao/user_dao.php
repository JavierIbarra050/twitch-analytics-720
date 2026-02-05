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
    $query = "INSERT INTO usuarios (email, api_key, jwt) VALUES (?, ?, '')";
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
    /* Consigue la conexion a la base de datos */
    $connection = getConnection();
    if (!$connection) return "e500";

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
    }else{
        return "e401";
    }
    return "e500";
}

?>