<?php
session_start();
require_once '../Modelo/DB.php';

if (isset($_POST['confirmar'])) {
    $nombre = trim($_POST['nombre']);
    $password = $_POST['password'];
    $foto = isset($_POST['foto']) ? $_POST['foto'] : '';

    if ($nombre === 'admin' && $password === 'adminPass') {
        $_SESSION['admin'] = true;
        header('Location: ../views/panelControl.php');
        exit();
    }

    $edad = isset($_POST['edad']) ? (int)$_POST['edad'] : 0;
    $genero = isset($_POST['genero']) ? $_POST['genero'] : '';

    if (empty($nombre) || empty($password) || empty($edad) || empty($genero)) {
        $_SESSION['error'] = "Por favor, rellena todos los campos.";
        header('Location: ../views/selecciónPersonajes.php');
        exit();
    }

    if (strtolower($nombre) === 'admin') {
        $_SESSION['error'] = "Contraseña incorrecta";
        header('Location: ../views/selecciónPersonajes.php');
        exit();
    }

    $usuarioExistente = obtenerJugador($nombre);

    if ($usuarioExistente) {
        if ($usuarioExistente['password'] === $password) {
            resetearPuntosJugador($usuarioExistente['idPuntos']);
            loguearUsuario($nombre, $foto);
        } else {
            $_SESSION['error'] = "Contraseña incorrecta.";
            header('Location: ../views/selecciónPersonajes.php');
            exit();
        }
    } else {
        registrarJugador($nombre, $password, $edad, $genero);
        loguearUsuario($nombre, $foto);
    }
}

function loguearUsuario($nombre, $foto)
{
    $_SESSION['nombre'] = $nombre;
    $_SESSION['foto'] = $foto;
    $_SESSION['confirmar'] = "1";
    header('Location: ../views/mapaInicial.php');
    exit();
}

header('Location: ../views/selecciónPersonajes.php');
exit();