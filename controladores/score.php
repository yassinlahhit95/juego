<?php
session_start();
require_once '../Modelo/DB.php';

$nombre = 'Jugador';

if (!empty($_POST['nombre'])) {
    $nombre = trim($_POST['nombre']);
} elseif (!empty($_SESSION['nombre'])) {
    $nombre = $_SESSION['nombre'];
}

$puntos = !empty($_POST['puntos']) ? (int)$_POST['puntos'] : 0;

actualizarPuntuacionFinal($nombre, $puntos);

echo "OK"; 