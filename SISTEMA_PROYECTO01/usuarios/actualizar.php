<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador'){
    header("Location: ../dashboard.php");
    exit();
}

require_once "../config/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $id_usuario = $_POST['id_usuario'];
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);

    if($password != ""){

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios 
                SET nombre = :nombre,
                    correo = :correo,
                    password = :password
                WHERE id_usuario = :id_usuario";

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":password", $password_hash);

    } else {

        $sql = "UPDATE usuarios 
                SET nombre = :nombre,
                    correo = :correo
                WHERE id_usuario = :id_usuario";

        $stmt = $conexion->prepare($sql);
    }

    $stmt->bindParam(":nombre", $nombre);
    $stmt->bindParam(":correo", $correo);
    $stmt->bindParam(":id_usuario", $id_usuario);
    $stmt->execute();

    header("Location: listar.php");
    exit();
}
?>