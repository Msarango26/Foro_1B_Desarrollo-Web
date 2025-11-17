<?php
require 'funciones.php';
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$correo = limpiar($_POST['correo']);
$clave = $_POST['clave'];
$captcha = strtoupper(trim($_POST['captcha']));

if ($captcha !== $_SESSION['captcha']) {
    header("Location: login.php?msg=Captcha incorrecto");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM personas WHERE correo=?");
$stmt->execute([$correo]);
$persona = $stmt->fetch();

if (!$persona) {
    header("Location: login.php?msg=Usuario no encontrado");
    exit;
}

if ($persona['bloqueado'] == 1) {
    header("Location: login.php?msg=Cuenta bloqueada, debe desbloquearla");
    exit;
}

if (password_verify($clave, $persona['contrasena'])) {

    $up = $pdo->prepare("UPDATE personas SET intentos_fallidos=0 WHERE cedula=?");
    $up->execute([$persona['cedula']]);

    session_regenerate_id(true);

    $_SESSION['usuario_cedula'] = $persona['cedula'];
    $_SESSION['usuario_nombre'] = $persona['nombre'];
    $_SESSION['usuario_correo'] = $persona['correo'];

    header("Location: panel.php");
    exit;

} else {

    $int = $persona['intentos_fallidos'] + 1;
    $bloq = ($int >= 3) ? 1 : 0;

    $up = $pdo->prepare("UPDATE personas SET intentos_fallidos=?, bloqueado=? WHERE cedula=?");
    $up->execute([$int, $bloq, $persona['cedula']]);

    if ($bloq) {
        header("Location: login.php?msg=Cuenta bloqueada por intentos fallidos");
    } else {
        header("Location: login.php?msg=Contraseña incorrecta ($int/3)");
    }
}
