<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

$id = $_GET['id'];

$sql = "DELETE FROM proyectos WHERE id_proyecto = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();

header("Location: listar.php");
exit();
?>