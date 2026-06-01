<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!isset($_SESSION['usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

if($_SESSION['rol'] != 'Administrador'){
    header("Location: ../dashboard.php");
    exit();
}

require_once "../config/conexion.php";

$sql = "SELECT usuarios.id_usuario, usuarios.nombre, usuarios.correo, roles.nombre_rol
        FROM usuarios
        INNER JOIN roles ON usuarios.id_rol = roles.id_rol
        ORDER BY usuarios.id_usuario DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Empleados</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="dashboard">
    <h1>Gestión de Empleados</h1>

    <a href="crear.php">Registrar empleado</a>
    <a href="../dashboard.php">Volver al dashboard</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($usuarios as $usuario){ ?>
                <tr>
                    <td><?php echo $usuario['id_usuario']; ?></td>
                    <td><?php echo $usuario['nombre']; ?></td>
                    <td><?php echo $usuario['correo']; ?></td>
                    <td><?php echo $usuario['nombre_rol']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $usuario['id_usuario']; ?>">Editar</a>

                        <?php if($usuario['id_usuario'] != $_SESSION['id_usuario']){ ?>
                            |
                            <a href="eliminar.php?id=<?php echo $usuario['id_usuario']; ?>"
                               onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                               Eliminar
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>