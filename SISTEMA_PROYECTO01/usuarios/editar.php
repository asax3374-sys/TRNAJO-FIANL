<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador'){
    header("Location: ../dashboard.php");
    exit();
}

require_once "../config/conexion.php";

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id_usuario = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Editar Usuario</h1>

    <form action="actualizar.php" method="POST" class="formulario">

        <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

        <label>Correo:</label>
        <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>" required>

        <label>Nueva contraseña:</label>
        <input type="password" name="password" placeholder="Dejar vacío si no cambia">

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="listar.php">Volver</a>
</div>

</body>
</html>