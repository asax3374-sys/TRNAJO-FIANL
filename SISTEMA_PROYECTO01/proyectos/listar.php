<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/conexion.php";

$sql = "SELECT 
            proyectos.id_proyecto,
            proyectos.nombre_proyecto,
            proyectos.descripcion,
            proyectos.fecha_inicio,
            proyectos.fecha_fin,
            proyectos.presupuesto,
            clientes.empresa,
            usuarios.nombre AS responsable,
            estados_proyecto.nombre_estado
        FROM proyectos
        INNER JOIN clientes ON proyectos.id_cliente = clientes.id_cliente
        INNER JOIN usuarios ON proyectos.id_usuario = usuarios.id_usuario
        INNER JOIN estados_proyecto ON proyectos.id_estado = estados_proyecto.id_estado
        ORDER BY proyectos.id_proyecto DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute();
$proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Proyectos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Gestión de Proyectos</h1>

    <a href="crear.php">Registrar proyecto</a>
    <a href="../dashboard.php">Volver al dashboard</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Proyecto</th>
                <th>Cliente</th>
                <th>Responsable</th>
                <th>Estado</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Presupuesto</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($proyectos as $proyecto){ ?>
                <tr>
                    <td><?php echo $proyecto['id_proyecto']; ?></td>
                    <td><?php echo $proyecto['nombre_proyecto']; ?></td>
                    <td><?php echo $proyecto['empresa']; ?></td>
                    <td><?php echo $proyecto['responsable']; ?></td>
                    <td><?php echo $proyecto['nombre_estado']; ?></td>
                    <td><?php echo $proyecto['fecha_inicio']; ?></td>
                    <td><?php echo $proyecto['fecha_fin']; ?></td>
                    <td>S/ <?php echo $proyecto['presupuesto']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $proyecto['id_proyecto']; ?>">Editar</a> |
                        <a href="eliminar.php?id=<?php echo $proyecto['id_proyecto']; ?>"
                           onclick="return confirm('¿Seguro que deseas eliminar este proyecto?')">
                           Eliminar
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>