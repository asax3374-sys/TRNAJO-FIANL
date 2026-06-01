<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador'){
    header("Location: ../dashboard.php");
    exit();
}

require_once "../config/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $id_rol = 2;

    $sql_verificar = "SELECT id_usuario FROM usuarios WHERE correo = :correo";
    $stmt_verificar = $conexion->prepare($sql_verificar);
    $stmt_verificar->bindParam(":correo", $correo);
    $stmt_verificar->execute();

    if($stmt_verificar->rowCount() > 0){
        header("Location: crear.php?error=correo");
        exit();
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios(id_rol, nombre, correo, password)
            VALUES(:id_rol, :nombre, :correo, :password)";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":id_rol", $id_rol);
    $stmt->bindParam(":nombre", $nombre);
    $stmt->bindParam(":correo", $correo);
    $stmt->bindParam(":password", $password_hash);

    $stmt->execute();

    header("Location: listar.php");
    exit();
}
?>