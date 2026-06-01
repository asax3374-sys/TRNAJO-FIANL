<?php
session_start();
require_once "../config/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);

    $sql = "SELECT usuarios.*, roles.nombre_rol
            FROM usuarios
            INNER JOIN roles
            ON usuarios.id_rol = roles.id_rol
            WHERE usuarios.correo = :correo";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":correo", $correo);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if($usuario && password_verify($password, $usuario['password'])){

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['usuario'] = $usuario['nombre'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['rol'] = $usuario['nombre_rol'];

        header("Location: ../dashboard.php");
        exit();

    } else {

        header("Location: login.php?error=1");
        exit();

    }

} else {

    header("Location: login.php");
    exit();

}
?>