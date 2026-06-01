<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador'){
    header("Location: ../dashboard.php");
    exit();
}

require_once "../config/conexion.php";

$id = $_GET['id'];

if($id == $_SESSION['id_usuario']){
    header("Location: listar.php");
    exit();
}

$sql = "DELETE FROM usuarios WHERE id_usuario = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();

header("Location: listar.php");
exit();
?>