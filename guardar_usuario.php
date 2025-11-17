<?php
require 'funciones.php';
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registrar_usuario.php");
    exit;
}

$cedula   = limpiar($_POST['cedula']);
$nombre   = limpiar($_POST['nombre']);
$apellido = limpiar($_POST['apellido']);
$correo   = limpiar($_POST['correo']);
$clave    = $_POST['clave'];
$confirmar = $_POST['confirmar'];

if ($cedula=='' || $nombre=='' || $apellido=='' || $correo=='' || $clave=='' || $confirmar=='') {
    header("Location: registrar_usuario.php?msg=Todos+los+campos+son+obligatorios");
    exit;
}

if ($clave !== $confirmar) {
    header("Location: registrar_usuario.php?msg=Las+contraseñas+no+coinciden");
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: registrar_usuario.php?msg=Correo+no+válido");
    exit;
}

if (strlen($clave) < 8) {
    header("Location: registrar_usuario.php?msg=La+contraseña+debe+tener+mínimo+8+caracteres");
    exit;
}

$stmt = $pdo->prepare("SELECT cedula FROM personas WHERE cedula=? OR correo=?");
$stmt->execute([$cedula, $correo]);

if ($stmt->fetch()) {
    header("Location: registrar_usuario.php?msg=La+cédula+o+el+correo+ya+están+registrados");
    exit;
}

$hash = password_hash($clave, PASSWORD_DEFAULT);

$insert = $pdo->prepare("
    INSERT INTO personas (cedula, nombre, apellido, correo, contrasena) 
    VALUES (?,?,?,?,?)
");

$insert->execute([$cedula, $nombre, $apellido, $correo, $hash]);

header("Location: login.php?msg=Registro+completo,+puedes+iniciar+sesión");
exit;
