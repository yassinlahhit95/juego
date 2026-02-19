<?php
session_start();
if (!isset($_SESSION['admin'])) exit;

require_once '../Modelo/DB.php';
$idJ = $_GET['idJugador'];
$idP = $_GET['idPuntos'];

$conexion = conexionBaseDatos();
mysqli_query($conexion, "DELETE FROM jugador WHERE idJugador = $idJ");
mysqli_query($conexion, "DELETE FROM puntos WHERE idPuntos = $idP");

header('Location: ../views/panelControl.php');
exit();
