<?php
require 'funciones.php';
require 'config.php';

$mensaje = isset($_GET['msg']) ? limpiar($_GET['msg']) : '';
?>
<!DOCTYPE HTML>
<html lang="es">
<head>
    <title>Registrar Usuario</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="estilos.css">

    <style>
        .password-container {
            position: relative;
        }
        .ver-pass {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body class="pagina-fondo is-preload">
<div id="wrapper"><div id="bg"></div><div id="overlay"></div><div id="main">

<div class="contenedor-principal">
    <h1>Registro de Usuario</h1>

    <?php if ($mensaje): ?>
        <div class="mensaje-error"><?= $mensaje ?></div>
    <?php endif; ?>

    <form action="guardar_usuario.php" method="POST" autocomplete="off">
        
        <div class="form-grupo">
            <label>Cédula</label>
            <input type="text" name="cedula" maxlength="10" required>
        </div>

        <div class="form-grupo">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="form-grupo">
            <label>Apellido</label>
            <input type="text" name="apellido" required>
        </div>

        <div class="form-grupo">
            <label>Correo electrónico</label>
            <input type="email" name="correo" required>
        </div>

        <div class="form-grupo">
            <label>Contraseña</label>
            <div class="password-container">
                <input type="password" id="clave" name="clave" minlength="8" required>
                <span class="ver-pass" onclick="togglePass('clave')">👁️</span>
            </div>
        </div>

        <div class="form-grupo">
            <label>Confirmar contraseña</label>
            <div class="password-container">
                <input type="password" id="confirmar" name="confirmar" minlength="8" required>
                <span class="ver-pass" onclick="togglePass('confirmar')">👁️</span>
            </div>
        </div>

        <button class="btn-principal">Registrar</button>
    </form>

    <div class="texto-inferior">
        ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
    </div>
</div>

</div></div></div>

<script>
function togglePass(id) {
    let input = document.getElementById(id);
    if (input.type === "password") input.type = "text";
    else input.type = "password";
}
</script>

</body>
</html>
