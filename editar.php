<?php
require 'funciones.php';
require 'config.php';
requerirLogin();

$cedula = $_GET['cedula'] ?? '';
if ($cedula === '') { header("Location: listar_usuarios.php"); exit; }

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre   = limpiar($_POST['nombre']);
    $apellido = limpiar($_POST['apellido']);
    $correo   = limpiar($_POST['correo']);

    if ($nombre=='' || $apellido=='' || $correo=='') {
        $msg = "Todos los campos son obligatorios";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $msg = "Correo no válido";
    } else {
        $upd = $pdo->prepare(
            "UPDATE personas SET nombre=?, apellido=?, correo=? WHERE cedula=?"
        );
        $upd->execute([$nombre, $apellido, $correo, $cedula]);
        header("Location: listar_usuarios.php");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM personas WHERE cedula=?");
$stmt->execute([$cedula]);
$persona = $stmt->fetch();

if (!$persona) { header("Location: listar_usuarios.php"); exit; }
?>
<!DOCTYPE HTML>
<html lang="es">
<head>
    <title>Editar Persona</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="pagina-fondo is-preload">

<div id="wrapper"><div id="bg"></div><div id="overlay"></div><div id="main">

<div class="contenedor-principal">
    <h1>Editar Persona</h1>

    <?php if($msg): ?>
    <div class="mensaje-error"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-grupo">
            <label>Cédula:</label>
            <input type="text" value="<?= limpiar($persona['cedula']) ?>" disabled>
        </div>

        <div class="form-grupo">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= limpiar($persona['nombre']) ?>" required>
        </div>

        <div class="form-grupo">
            <label>Apellido:</label>
            <input type="text" name="apellido" value="<?= limpiar($persona['apellido']) ?>" required>
        </div>

        <div class="form-grupo">
            <label>Correo:</label>
            <input type="email" name="correo" value="<?= limpiar($persona['correo']) ?>" required>
        </div>

        <button class="btn-principal">Guardar cambios</button>
    </form>

    <div class="texto-inferior">
        <a href="listar_usuarios.php">Volver</a>
    </div>
</div>

</div></div></div>

</body>
</html>
