<?php
require 'funciones.php';
require 'config.php';
requerirLogin();
?>
<!DOCTYPE HTML>
<html lang="es">
<head>
    <title>Panel</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="pagina-fondo is-preload">

<div id="wrapper">
    <div id="bg"></div>
    <div id="overlay"></div>
    <div id="main">

        <div class="contenedor-principal">
            <h1>Bienvenido <?php echo limpiar($_SESSION['usuario_nombre']); ?></h1>

            <p><strong>Cédula:</strong> <?php echo limpiar($_SESSION['usuario_cedula']); ?></p>
            <p><strong>Correo:</strong> <?php echo limpiar($_SESSION['usuario_correo']); ?></p>

            <div style="text-align:center;margin-top:20px;">
                <a href="listar_usuarios.php" class="btn-secundario">Personas registradas</a>
                <a href="logout.php" class="btn-secundario">Cerrar sesión</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
