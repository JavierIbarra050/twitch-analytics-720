<?php

    function getConnection() {
        $connection = null;
        $database_url = "mysql://root:BkCWOHnbAXdzYycWhAgpFwPVgeNmzTFG@shortline.proxy.rlwy.net:52870/railway";

        $db_parts = parse_url($database_url);
        $host = $db_parts['host'];
        $user = $db_parts['user'];
        $pass = $db_parts['pass'];
        $port = $db_parts['port'];
        $db_name = ltrim($db_parts['path'], '/');
        

        try {
            $connection = mysqli_connect($host, $user, $pass, $db_name, $port)
                or die("Error al conectar a la base de datos: " . mysqli_connect_error());
            mysqli_query($connection, "SET NAMES 'utf8'");

        } catch (PDOException $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
            exit;
        }

        return $connection;
    }
