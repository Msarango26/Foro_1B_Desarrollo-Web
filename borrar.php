<?php
require 'funciones.php';
require 'config.php';
requerirLogin();

$cedula = $_GET['cedula'] ?? '';
if ($cedula === '') { header("Location: listar_usuarios.php"); exit; }

$del = $pdo->prepare("DELETE FROM personas WHERE cedula=?");
$del->execute([$cedula]);

header("Location: listar_usuarios.php");
