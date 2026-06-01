<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $id_cliente = $_POST['id_cliente'];
    $id_usuario = $_POST['id_usuario'];
    $id_estado = $_POST['id_estado'];
    $nombre_proyecto = trim($_POST['nombre_proyecto']);
    $descripcion = trim($_POST['descripcion']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $presupuesto = $_POST['presupuesto'];

    $sql = "INSERT INTO proyectos(
                id_cliente, id_usuario, id_estado, nombre_proyecto,
                descripcion, fecha_inicio, fecha_fin, presupuesto
            )
            VALUES(
                :id_cliente, :id_usuario, :id_estado, :nombre_proyecto,
                :descripcion, :fecha_inicio, :fecha_fin, :presupuesto
            )";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":id_cliente", $id_cliente);
    $stmt->bindParam(":id_usuario", $id_usuario);
    $stmt->bindParam(":id_estado", $id_estado);
    $stmt->bindParam(":nombre_proyecto", $nombre_proyecto);
    $stmt->bindParam(":descripcion", $descripcion);
    $stmt->bindParam(":fecha_inicio", $fecha_inicio);
    $stmt->bindParam(":fecha_fin", $fecha_fin);
    $stmt->bindParam(":presupuesto", $presupuesto);
    $stmt->execute();

    header("Location: listar.php");
    exit();
}
?>