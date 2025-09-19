<?php
require_once  '../CONEXION/conexion.php';  // HEREDA LO DE ESTA RUTA  //

class datos {

    function obtenerDatos(){
        $connection = connection();
        $sql = "SELECT * FROM datos;";
        $respuesta = $connection->query($sql);
        $datos = $respuesta->fetch_all(MYSQLI_ASSOC);
        return $datos;
    }


    function agregarDatos($dato1,$dato2){
        $sql = "INSERT INTO basedatos VALUES('$dato1', '$dato2');";
      
        $connection = connection();
        $respuesta = $connection->query($sql);
        return $respuesta;
    }

    function eliminarDatos($id)
    {
        $sql = "DELETE FROM datos WHERE(id='$id');";
        $connection = connection();
        $respuesta = $connection->query($sql);
        return $respuesta;
    }
}

?>