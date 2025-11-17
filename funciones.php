<?php
session_start();

function generarCaptcha()
{
    $chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $c = "";
    for ($i = 0; $i < 6; $i++) {
        $c .= $chars[random_int(0, strlen($chars) - 1)];
    }
    $_SESSION['captcha'] = $c;
}

function requerirLogin()
{
    if (empty($_SESSION['usuario_cedula'])) {
        header("Location: login.php");
        exit;
    }
}

function limpiar($valor)
{
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}
