<?php

require_once '../MODELO/modelo.php';  // HEREDA LO DE ESTA RUTA  //

$funcion = $_GET['function'] ?? '';

switch ($funcion) {

    case "agregar":

        agregarDatos();

        break;

    case "eliminar":

        eliminarDatos();

        break;

    case "obtener":

        obtenerDatos();

        break;
}

function obtenerDatos()
{
    $resultado = (new datos())->obtenerDatos();
    echo json_encode($resultado);
}

function agregarDatos()
{

    $datos1 = $_POST['datos1'];
    $datos2 = $_POST['datos2'];
    $resultado = (new datos())->agregarDatos($datos1, $datos2);
    echo json_encode($resultado);
}

function eliminarDatos()
{

    $id = $_POST['id'];
    $resultado = (new datos())->eliminarDatos($id);
    echo json_encode($resultado);
}
