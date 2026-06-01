<?php
session_start();

if(isset($_SESSION['usuario'])){
    header("Location: ../dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Proyectos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<div class="contenedor-login">
    <form action="validar_login.php" method="POST" class="formulario">
        <h2>Iniciar Sesión</h2>

        <?php if(isset($_GET['error'])) { ?>
            <p class="error">Correo o contraseña incorrectos</p>
        <?php } ?>

        <?php if(isset($_GET['registro'])) { ?>
            <p class="success">Usuario registrado correctamente</p>
        <?php } ?>

        <label>Correo:</label>
        <input type="email" name="correo" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button type="submit">Ingresar</button>

        <p class="nota">Los usuarios empleados son registrados por el administrador.</p>
    </form>
</div>

</body>
</html>