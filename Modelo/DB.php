<?php

function conexionBaseDatos()
{
    $conexion = mysqli_connect(
        'localhost',
        'root',
        '',
        'juegoyassinalex'
    );

    if (!$conexion) {
        die('Error de conexión: ' . mysqli_connect_error());
    }

    return $conexion;
}

function obtenerJugador($nombre)
{
    $conexion = conexionBaseDatos();
    $stmt = mysqli_prepare($conexion, "SELECT * FROM jugador WHERE nombreJugador = ?");
    mysqli_stmt_bind_param($stmt, "s", $nombre);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($resultado);
    mysqli_close($conexion);
    return $user;
}

function registrarJugador($nombre, $password, $edad, $genero) {
    $conexion = conexionBaseDatos();

    $stmtPuntos = mysqli_prepare($conexion, "INSERT INTO puntos (numeroPuntos) VALUES (0)");
    mysqli_stmt_execute($stmtPuntos);
    $idPuntos = mysqli_insert_id($conexion);
    mysqli_stmt_close($stmtPuntos);
    $stmtJugador = mysqli_prepare(
        $conexion, 
        "INSERT INTO jugador (nombreJugador, password, edad, genero, idPuntos) VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmtJugador, "ssisi", $nombre, $password, $edad, $genero, $idPuntos);    
    $success = mysqli_stmt_execute($stmtJugador);
    mysqli_stmt_close($stmtJugador);
    mysqli_close($conexion);
    return $success;
}



function listarPuntuacion($limite = 10, $orden = 'puntos')
{
    $conexion = conexionBaseDatos();

    $orderBy = ($orden === 'fecha') ? "j.fecha_creacion DESC" : "p.numeroPuntos DESC";

    $sql = "SELECT j.idJugador, j.nombreJugador, j.fecha_creacion, p.idPuntos, p.numeroPuntos
            FROM jugador j
            JOIN puntos p ON j.idPuntos = p.idPuntos
            ORDER BY $orderBy
            LIMIT ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $limite);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $puntuaciones = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
    return $puntuaciones;
}

function agregarPuntuacion($nombre, $puntos)
{
    $conexion = conexionBaseDatos();

    $stmt = mysqli_prepare($conexion, "SELECT idPuntos FROM jugador WHERE nombreJugador = ?");
    mysqli_stmt_bind_param($stmt, "s", $nombre);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $jugador = mysqli_fetch_assoc($resultado);

    if ($jugador) {
        $idPuntos = $jugador['idPuntos'];
        $stmtUpdate = mysqli_prepare($conexion, "UPDATE puntos SET numeroPuntos = numeroPuntos + ? WHERE idPuntos = ?");
        mysqli_stmt_bind_param($stmtUpdate, "ii", $puntos, $idPuntos);
        $success = mysqli_stmt_execute($stmtUpdate);

        mysqli_stmt_close($stmtUpdate);
    } else {
        $success = false;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
    return $success;
}


function obtenerTotalJugadores()
{
    $conexion = conexionBaseDatos();
    $resultado = mysqli_query($conexion, "SELECT COUNT(*) as total FROM jugador");
    $fila = mysqli_fetch_assoc($resultado);
    mysqli_close($conexion);
    return $fila['total'];
}

function obtenerSumaPuntos()
{
    $conexion = conexionBaseDatos();
    $resultado = mysqli_query($conexion, "SELECT SUM(numeroPuntos) as total_puntos FROM puntos");
    $fila = mysqli_fetch_assoc($resultado);
    mysqli_close($conexion);
    return $fila['total_puntos'];
}

function obtenerUltimoJugador()
{
    $conexion = conexionBaseDatos();
    $sql = "SELECT nombreJugador FROM jugador ORDER BY fecha_creacion DESC LIMIT 1";
    $resultado = mysqli_query($conexion, $sql);
    $fila = mysqli_fetch_assoc($resultado);
    mysqli_close($conexion);

    return $fila ? $fila['nombreJugador'] : "vacio";
}


function actualizarPuntuacionFinal($nombre, $nuevosPuntos) {
    $conexion = conexionBaseDatos();
    
    $sql = "UPDATE puntos p 
            JOIN jugador j ON p.idPuntos = j.idPuntos 
            SET p.numeroPuntos = ? 
            WHERE j.nombreJugador = ?";
            
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ds", $nuevosPuntos, $nombre);
    mysqli_stmt_execute($stmt);
    
    mysqli_stmt_close($stmt); 
    mysqli_close($conexion);
}
function resetearPuntosJugador($idPuntos) {
    $conexion = conexionBaseDatos();    
    $id = (int)$idPuntos;
    $sql = "UPDATE puntos SET numeroPuntos = 0 WHERE idPuntos = $id";
    $resultado = mysqli_query($conexion, $sql);
    mysqli_close($conexion);
    return $resultado;
}