<?php

function connect()
{

    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "explora_caminantes";

    $conexion = new mysqli($host, $user, $password, $dbname);

    /* if ($conexion) {
        echo "Conexion exitosa";
    } else {
        echo "Conexion invalidad";
    } */
    return $conexion;
}

connect();
