<?php
require 'funciones.php';
require 'config.php';

$mensaje = '';
$es_ok = false; // para saber si fue correcto

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // NO generamos captcha aquí, usamos el que ya estaba en la sesión
    $cedula  = limpiar($_POST['cedula'] ?? '');
    $nueva   = $_POST['nueva'] ?? '';
    $captcha_usuario = strtoupper(trim($_POST['captcha'] ?? ''));
    $captcha_correcto = strtoupper($_SESSION['captcha'] ?? '');

    if ($cedula === '' || $nueva === '' || $captcha_usuario === '') {
        $mensaje = 'Todos los campos son obligatorios';
    } elseif ($captcha_usuario !== $captcha_correcto) {
        $mensaje = 'Captcha incorrecto';
    } elseif (strlen($nueva) < 8) {
        $mensaje = 'La nueva contraseña debe tener al menos 8 caracteres';
    } else {
        // Buscar la cédula
        $stmt = $pdo->prepare('SELECT cedula FROM personas WHERE cedula = ?');
        $stmt->execute([$cedula]);

        if ($stmt->fetch()) {
            $hash = password_hash($nueva, PASSWORD_DEFAULT);

            $upd = $pdo->prepare('UPDATE personas 
                                  SET contrasena = ?, intentos_fallidos = 0, bloqueado = 0 
                                  WHERE cedula = ?');
            $upd->execute([$hash, $cedula]);

            $mensaje = 'Cuenta desbloqueada y contraseña actualizada. Ahora puedes iniciar sesión.';
            $es_ok = true;
        } else {
            $mensaje = 'No existe una persona con esa cédula.';
        }
    }

    // Después de procesar el POST, generamos un nuevo captcha para la siguiente vez
    generarCaptcha();

} else {
    // Primera vez que se abre el formulario (GET)
    generarCaptcha();
}
?>
<!DOCTYPE HTML>
<html lang="es">
<head>
    <title>Desbloquear cuenta</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="estilos.css" />
</head>
<body class="pagina-fondo is-preload">
    <div id="wrapper">
        <div id="bg"></div>
        <div id="overlay"></div>
        <div id="main">

            <section>
                <div class="contenedor-principal">
                    <h1>Desbloquear Cuenta</h1>

                    <?php if ($mensaje): ?>
                        <div class="<?= $es_ok ? 'mensaje-ok' : 'mensaje-error' ?>">
                            <?= limpiar($mensaje) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off">
                        <div class="form-grupo">
                            <label for="cedula">Cédula:</label>
                            <input type="text" name="cedula" id="cedula" required maxlength="10">
                        </div>

                        <div class="form-grupo">
                            <label for="nueva">Nueva contraseña:</label>
                            <input type="password" name="nueva" id="nueva" required minlength="8">
                        </div>

                        <div class="form-grupo">
                            <label>Código Captcha</label>
                            <div class="caja-captcha">
                                <?= $_SESSION['captcha'] ?>
                            </div>
                            <input type="text" name="captcha" required placeholder="Escribe el código">
                        </div>

                        <button type="submit" class="btn-principal">Desbloquear</button>
                    </form>

                    <div class="texto-inferior">
                        <a href="login.php">Volver</a>
                    </div>
                </div>
            </section>

        </div>
    </div>
</body>
</html>
