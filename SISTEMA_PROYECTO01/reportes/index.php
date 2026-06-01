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
    <title>Reportes</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Reportes del Sistema</h1>

    <p>Seleccione el reporte que desea visualizar, imprimir o guardar como PDF.</p>

    <div class="menu">
        <a href="reporte_clientes.php">Reporte de Clientes</a>
        <a href="reporte_proyectos.php">Reporte de Proyectos</a>
        <a href="reporte_tareas.php">Reporte de Tareas</a>
        <a href="../dashboard.php">Volver al Dashboard</a>
    </div>
</div>

</body>
</html>
