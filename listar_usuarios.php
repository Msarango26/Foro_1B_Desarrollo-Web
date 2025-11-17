<?php
require 'funciones.php';
require 'config.php';
requerirLogin();

$stmt = $pdo->query("SELECT cedula, nombre, apellido, correo FROM personas ORDER BY apellido, nombre");
$lista = $stmt->fetchAll();
?>
<!DOCTYPE HTML>
<html lang="es">
<head>
    <title>Personas registradas</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="pagina-fondo is-preload">

<div id="wrapper">
    <div id="bg"></div>
    <div id="overlay"></div>
    <div id="main">

        <div class="contenedor-tabla">
            <h2>Personas Registradas</h2>

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista as $p): ?>
                        <tr>
                            <td><?= limpiar($p['nombre']) ?></td>
                            <td><?= limpiar($p['apellido']) ?></td>
                            <td><?= limpiar($p['correo']) ?></td>
                            <td class="acciones">
                                <a href="editar.php?cedula=<?= $p['cedula'] ?>">Editar</a>
                                <a href="borrar.php?cedula=<?= $p['cedula'] ?>" onclick="return confirm('¿Seguro?')">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="texto-inferior">
                <a href="panel.php">Volver</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
