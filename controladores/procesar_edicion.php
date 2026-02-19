<?php
session_start();
require_once '../Modelo/DB.php';
if (!isset($_SESSION['admin'])) {
    header('Location: ../views/selecciónPersonajes.php');
    exit();
}
if (isset($_POST['idJugador'])) {
    $conexion = conexionBaseDatos();
    $idJ = (int)$_POST['idJugador'];
    $idP = (int)$_POST['idPuntos'];
    $nombre = $_POST['nombreJugador'];
    $puntos = $_POST['puntuacion'];
    $sql1 = "UPDATE jugador SET nombreJugador = '$nombre' WHERE idJugador = $idJ";
    mysqli_query($conexion, $sql1);

    $sql2 = "UPDATE puntos SET numeroPuntos = $puntos WHERE idPuntos = $idP";
    mysqli_query($conexion, $sql2);

    mysqli_close($conexion);
    header('Location: ../views/panelControl.php?msg=updated');
    exit();
} else {
    header('Location: ../views/panelControl.php');
    exit();
}