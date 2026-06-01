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

$sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Clientes</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="reporte-contenedor">

    <div class="reporte-header">
        <img src="../assets/img/logo.png" class="reporte-logo">
        <div class="reporte-titulo">
            <h1>Reporte de Clientes</h1>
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
                    <th>Nombre</th>
                    <th>Empresa</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Fecha Registro</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($clientes as $cliente){ ?>
                    <tr>
                        <td><?php echo $cliente['id_cliente']; ?></td>
                        <td><?php echo $cliente['nombre']; ?></td>
                        <td><?php echo $cliente['empresa']; ?></td>
                        <td><?php echo $cliente['telefono']; ?></td>
                        <td><?php echo $cliente['correo']; ?></td>
                        <td><?php echo $cliente['direccion']; ?></td>
                        <td><?php echo $cliente['fecha_registro']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
