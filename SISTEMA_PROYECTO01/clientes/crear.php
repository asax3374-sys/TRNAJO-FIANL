<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Registrar Cliente</h1>

    <form action="guardar.php" method="POST" class="formulario">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Empresa:</label>
        <input type="text" name="empresa" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono">

        <label>Correo:</label>
        <input type="email" name="correo">

        <label>Dirección:</label>
        <input type="text" name="direccion">

        <button type="submit">Guardar cliente</button>
    </form>

    <br>
    <a href="listar.php">Volver</a>
</div>

</body>
</html>