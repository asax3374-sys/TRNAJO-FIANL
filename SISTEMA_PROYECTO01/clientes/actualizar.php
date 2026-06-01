<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $id_cliente = $_POST['id_cliente'];
    $nombre = trim($_POST['nombre']);
    $empresa = trim($_POST['empresa']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);

    $sql = "UPDATE clientes SET
            nombre = :nombre,
            empresa = :empresa,
            telefono = :telefono,
            correo = :correo,
            direccion = :direccion
            WHERE id_cliente = :id_cliente";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":nombre", $nombre);
    $stmt->bindParam(":empresa", $empresa);
    $stmt->bindParam(":telefono", $telefono);
    $stmt->bindParam(":correo", $correo);
    $stmt->bindParam(":direccion", $direccion);
    $stmt->bindParam(":id_cliente", $id_cliente);
    $stmt->execute();

    header("Location: listar.php");
    exit();
}
?>