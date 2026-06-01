<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!isset($_SESSION['usuario'])){
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Sistema Web de Gestión de Proyectos</h1>

    <p>Bienvenido: <strong><?php echo $_SESSION['usuario']; ?></strong></p>
    <p>Rol: <strong><?php echo $_SESSION['rol']; ?></strong></p>

    <div class="menu">
        <a href="clientes/listar.php">Gestión de Clientes</a>
        <a href="proyectos/listar.php">Gestión de Proyectos</a>
        <a href="tareas/listar.php">Gestión de Tareas</a>
        <a href="reportes/index.php">Reportes</a>
        <a href="logout.php" class="salir">Cerrar Sesión</a>
        <?php if($_SESSION['rol'] == 'Administrador'){ ?>
    <a href="usuarios/listar.php">Gestión de Empleados</a>
<?php } ?>
    </div>
</div>

</body>
</html>