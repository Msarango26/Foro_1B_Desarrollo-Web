<?php
require 'funciones.php';
require 'config.php';

if (!empty($_SESSION['usuario_cedula'])) {
    header("Location: panel.php");
    exit;
}

generarCaptcha();
$mensaje = isset($_GET['msg']) ? limpiar($_GET['msg']) : '';
?>
<!DOCTYPE HTML>
<html lang="es">
<head>
    <title>Login</title>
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
            <h1>Iniciar Sesión</h1>

            <?php if ($mensaje): ?>
                <div class="mensaje-error"><?= $mensaje ?></div>
            <?php endif; ?>

            <form action="procesar_login.php" method="POST">
                <div class="form-grupo">
                    <label>Correo</label>
                    <input type="email" name="correo" required>
                </div>

                <div class="form-grupo">
                    <label>Contraseña</label>
                    <input type="password" name="clave" required>
                </div>

                <div class="form-grupo">
                    <label>Código Captcha</label>
                    <div class="caja-captcha"><?= $_SESSION['captcha'] ?></div>
                    <input type="text" name="captcha" required>
                </div>

                <button class="btn-principal">Ingresar</button>
            </form>

            <div class="texto-inferior">
                ¿No tienes cuenta? <a href="registrar_usuario.php">Regístrate</a><br>
                ¿Cuenta bloqueada? <a href="desbloquear_cuenta.php">Desbloquear</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
