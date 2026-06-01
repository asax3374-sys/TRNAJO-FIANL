<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

$clientes = $conexion->query("SELECT * FROM clientes ORDER BY empresa ASC")->fetchAll(PDO::FETCH_ASSOC);
$usuarios = $conexion->query("SELECT * FROM usuarios ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$estados = $conexion->query("SELECT * FROM estados_proyecto ORDER BY id_estado ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Proyecto</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Registrar Proyecto</h1>

    <form action="guardar.php" method="POST" class="formulario">

        <label>Cliente:</label>
        <select name="id_cliente" required>
            <option value="">Seleccione cliente</option>
            <?php foreach($clientes as $cliente){ ?>
                <option value="<?php echo $cliente['id_cliente']; ?>">
                    <?php echo $cliente['empresa']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Responsable:</label>
        <select name="id_usuario" required>
            <option value="">Seleccione responsable</option>
            <?php foreach($usuarios as $usuario){ ?>
                <option value="<?php echo $usuario['id_usuario']; ?>">
                    <?php echo $usuario['nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Estado:</label>
        <select name="id_estado" required>
            <option value="">Seleccione estado</option>
            <?php foreach($estados as $estado){ ?>
                <option value="<?php echo $estado['id_estado']; ?>">
                    <?php echo $estado['nombre_estado']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Nombre del proyecto:</label>
        <input type="text" name="nombre_proyecto" required>

        <label>Descripción:</label>
        <textarea name="descripcion"></textarea>

        <label>Fecha inicio:</label>
        <input type="date" name="fecha_inicio">

        <label>Fecha fin:</label>
        <input type="date" name="fecha_fin">

        <label>Presupuesto:</label>
        <input type="number" step="0.01" name="presupuesto">

        <button type="submit">Guardar proyecto</button>
    </form>

    <br>
    <a href="listar.php">Volver</a>
</div>

</body>
</html>