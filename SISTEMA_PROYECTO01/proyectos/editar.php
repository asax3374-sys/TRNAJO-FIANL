<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

$id = $_GET['id'];

$sql = "SELECT * FROM proyectos WHERE id_proyecto = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();
$proyecto = $stmt->fetch(PDO::FETCH_ASSOC);

$clientes = $conexion->query("SELECT * FROM clientes ORDER BY empresa ASC")->fetchAll(PDO::FETCH_ASSOC);
$usuarios = $conexion->query("SELECT * FROM usuarios ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$estados = $conexion->query("SELECT * FROM estados_proyecto ORDER BY id_estado ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Editar Proyecto</h1>

    <form action="actualizar.php" method="POST" class="formulario">

        <input type="hidden" name="id_proyecto" value="<?php echo $proyecto['id_proyecto']; ?>">

        <label>Cliente:</label>
        <select name="id_cliente" required>
            <?php foreach($clientes as $cliente){ ?>
                <option value="<?php echo $cliente['id_cliente']; ?>"
                    <?php if($cliente['id_cliente'] == $proyecto['id_cliente']) echo "selected"; ?>>
                    <?php echo $cliente['empresa']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Responsable:</label>
        <select name="id_usuario" required>
            <?php foreach($usuarios as $usuario){ ?>
                <option value="<?php echo $usuario['id_usuario']; ?>"
                    <?php if($usuario['id_usuario'] == $proyecto['id_usuario']) echo "selected"; ?>>
                    <?php echo $usuario['nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Estado:</label>
        <select name="id_estado" required>
            <?php foreach($estados as $estado){ ?>
                <option value="<?php echo $estado['id_estado']; ?>"
                    <?php if($estado['id_estado'] == $proyecto['id_estado']) echo "selected"; ?>>
                    <?php echo $estado['nombre_estado']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Nombre del proyecto:</label>
        <input type="text" name="nombre_proyecto" value="<?php echo $proyecto['nombre_proyecto']; ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion"><?php echo $proyecto['descripcion']; ?></textarea>

        <label>Fecha inicio:</label>
        <input type="date" name="fecha_inicio" value="<?php echo $proyecto['fecha_inicio']; ?>">

        <label>Fecha fin:</label>
        <input type="date" name="fecha_fin" value="<?php echo $proyecto['fecha_fin']; ?>">

        <label>Presupuesto:</label>
        <input type="number" step="0.01" name="presupuesto" value="<?php echo $proyecto['presupuesto']; ?>">

        <button type="submit">Actualizar proyecto</button>
    </form>

    <br>
    <a href="listar.php">Volver</a>
</div>

</body>
</html>