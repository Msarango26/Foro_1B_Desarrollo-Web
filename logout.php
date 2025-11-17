<?php
require 'funciones.php';

$_SESSION = [];
session_destroy();

header("Location: login.php?msg=Sesión cerrada correctamente");
