<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = trim($_POST['nombre']);
    $empresa = trim($_POST['empresa']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);

    $sql = "INSERT INTO clientes(nombre, empresa, telefono, correo, direccion)
            VALUES(:nombre, :empresa, :telefono, :correo, :direccion)";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":nombre", $nombre);
    $stmt->bindParam(":empresa", $empresa);
    $stmt->bindParam(":telefono", $telefono);
    $stmt->bindParam(":correo", $correo);
    $stmt->bindParam(":direccion", $direccion);
    $stmt->execute();

    header("Location: listar.php");
    exit();
}
?>