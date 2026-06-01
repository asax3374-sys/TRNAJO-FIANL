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
            tareas.fecha_registro,
            proyectos.nombre_proyecto,
            responsable.nombre AS responsable,
            creador.nombre AS creador,
            prioridades.nombre_prioridad,
            estados_tarea.nombre_estado
        FROM tareas
        INNER JOIN proyectos ON tareas.id_proyecto = proyectos.id_proyecto
        INNER JOIN usuarios AS responsable ON tareas.id_usuario = responsable.id_usuario
        LEFT JOIN usuarios AS creador ON tareas.id_creador = creador.id_usuario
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
    <title>Reporte de Tareas</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="reporte-contenedor">

    <div class="reporte-header">
        <img src="../assets/img/logo.png" class="reporte-logo">
        <div class="reporte-titulo">
            <h1>Reporte de Tareas</h1>
            <p>Sistema Web de Gestión de Proyectos</p>
            <p>Generado por: <?php echo $_SESSION['usuario']; ?></p>
        </div>
    </div>

    <div class="reporte-acciones no-print">
        <button onclick="window.print()">Imprimir / Guardar PDF</button>
        <a href="index.php">Volver a Reportes</a>
        <a href="../dashboard.php">Dashboard</a>
    </div>

    <div class="reporte-tabla">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tarea</th>
                    <th>Proyecto</th>
                    <th>Responsable</th>
                    <th>Registrado por</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tareas as $tarea){ ?>
                    <tr>
                        <td><?php echo $tarea['id_tarea']; ?></td>
                        <td><?php echo $tarea['titulo']; ?></td>
                        <td><?php echo $tarea['nombre_proyecto']; ?></td>
                        <td><?php echo $tarea['responsable']; ?></td>
                        <td><?php echo $tarea['creador']; ?></td>
                        <td><?php echo $tarea['nombre_prioridad']; ?></td>
                        <td><?php echo $tarea['nombre_estado']; ?></td>
                        <td><?php echo $tarea['fecha_inicio']; ?></td>
                        <td><?php echo $tarea['fecha_fin']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
