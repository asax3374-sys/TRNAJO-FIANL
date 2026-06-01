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
            proyectos.fecha_registro,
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
    <title>Reporte de Proyectos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="reporte-contenedor">

    <div class="reporte-header">
        <img src="../assets/img/logo.png" class="reporte-logo">
        <div class="reporte-titulo">
            <h1>Reporte de Proyectos</h1>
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
                    <th>Proyecto</th>
                    <th>Cliente</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Presupuesto</th>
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
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
