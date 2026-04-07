<?php
    /*
        Esta funcion se encarga de realizar la conexion con la BDD. 
        Su objetivo es brindar esa conexion al resto de programas.
    */
    function getConnection() {
        $connection = null;
        $database_url = "mysql://twitchanalytics2526:6dJ12AM!PdA@mysql-twitchanalytics2526.alwaysdata.net:3306/twitchanalytics2526_db";
        
        /* Se parsean las partes para despues crear la conexion */
        $db_parts = parse_url($database_url);
        $host = $db_parts['host'];
        $user = $db_parts['user'];
        $pass = $db_parts['pass'];
        $port = $db_parts['port'];
        $db_name = ltrim($db_parts['path'], '/');
        
        /*
            Se intenta crear la conexion con las partes separadas previamente.
            Si no se consigue, devuelve error interno.
        */
        try {
            $connection = mysqli_connect($host, $user, $pass, $db_name, $port);


            mysqli_query($connection, "SET NAMES 'utf8'");



        } catch (PDOException $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
            exit;
        }

        /* Devuelve la instancia de la conexion */
        return $connection;
    }
?>