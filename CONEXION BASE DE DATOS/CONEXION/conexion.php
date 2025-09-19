<?php

function connection () {
    $host = "localhost";   // SI EL HOST ES LOCAL O EXTERNO  //
    $usuario = "root";    // EL SUSARIO //
    $password = "";      // LA CONRASEÑA -- SI NO TIENE CONTRASEÑA SOLO VAN LAS "" VACIAS //
    $bd = "";     // NOMBRE DE LA BASE DE DATOS //
    $puerto = 3306;     // PUERTO PREDETERMINADO //
    $conn = new mysqli ($host, $usuario, $password, $bd, $puerto);
    


    // PARA VERIFICAR LA CONEXION //

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    } else {
        echo "Conexión exitosa";
    }

    return $conn;
}



?>