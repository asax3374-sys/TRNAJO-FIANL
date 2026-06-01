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
            tareas.id_tarea,
            tareas.titulo,
            tareas.descripcion,
            tareas.fecha_inicio,
            tareas.fecha_fin,
            proyectos.nombre_proyecto,
            usuarios.nombre AS responsable,
            prioridades.nombre_prioridad,
            estados_tarea.nombre_estado
        FROM tareas
        INNER JOIN proyectos ON tareas.id_proyecto = proyectos.id_proyecto
        INNER JOIN usuarios ON tareas.id_usuario = usuarios.id_usuario
        INNER JOIN prioridades ON tareas.id_prioridad = prioridades.id_prioridad
        INNER JOIN estados_tarea ON tareas.id_estado_tarea = estados_tarea.id_estado_tarea
        ORDER BY tareas.id_tarea DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute();
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Tareas</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Gestión de Tareas</h1>

    <a href="crear.php">Registrar tarea</a>
    <a href="../dashboard.php">Volver al dashboard</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tarea</th>
                <th>Proyecto</th>
                <th>Responsable</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($tareas as $tarea){ ?>
                <tr>
                    <td><?php echo $tarea['id_tarea']; ?></td>
                    <td><?php echo $tarea['titulo']; ?></td>
                    <td><?php echo $tarea['nombre_proyecto']; ?></td>
                    <td><?php echo $tarea['responsable']; ?></td>
                    <td><?php echo $tarea['nombre_prioridad']; ?></td>
                    <td><?php echo $tarea['nombre_estado']; ?></td>
                    <td><?php echo $tarea['fecha_inicio']; ?></td>
                    <td><?php echo $tarea['fecha_fin']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $tarea['id_tarea']; ?>">Editar</a> |
                        <a href="eliminar.php?id=<?php echo $tarea['id_tarea']; ?>"
                           onclick="return confirm('¿Seguro que deseas eliminar esta tarea?')">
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