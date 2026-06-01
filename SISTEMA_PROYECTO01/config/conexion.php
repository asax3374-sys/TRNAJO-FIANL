<?php

$host = "localhost";
$bd = "bd_sistema_proyectos";
$usuario = "root";
$password = "";

try {

    $conexion = new PDO(
        "mysql:host=$host;dbname=$bd;charset=utf8",
        $usuario,
        $password
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // echo "Conexión exitosa";

} catch(PDOException $e){

    echo "Error de conexión: " . $e->getMessage();

}

?>