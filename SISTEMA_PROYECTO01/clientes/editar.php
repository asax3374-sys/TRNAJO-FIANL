<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

$id = $_GET['id'];

$sql = "SELECT * FROM clientes WHERE id_cliente = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();

$cliente = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Editar Cliente</h1>

    <form action="actualizar.php" method="POST" class="formulario">

        <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $cliente['nombre']; ?>" required>

        <label>Empresa:</label>
        <input type="text" name="empresa" value="<?php echo $cliente['empresa']; ?>" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?php echo $cliente['telefono']; ?>">

        <label>Correo:</label>
        <input type="email" name="correo" value="<?php echo $cliente['correo']; ?>">

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?php echo $cliente['direccion']; ?>">

        <button type="submit">Actualizar cliente</button>
    </form>

    <br>
    <a href="listar.php">Volver</a>
</div>

</body>
</html>