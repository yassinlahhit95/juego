<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header('Location: selecciónPersonajes.php');
  exit();
}

require_once '../Modelo/DB.php';

$idJugador = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$jugadorActual = null;

if ($idJugador > 0) {
  $conexion = conexionBaseDatos();

  $sql = "SELECT j.idJugador, j.nombreJugador, p.idPuntos, p.numeroPuntos 
            FROM jugador j 
            JOIN puntos p ON j.idPuntos = p.idPuntos 
            WHERE j.idJugador = ?";

  $stmt = mysqli_prepare($conexion, $sql);
  mysqli_stmt_bind_param($stmt, "i", $idJugador);
  mysqli_stmt_execute($stmt);
  $resultado = mysqli_stmt_get_result($stmt);
  $jugadorActual = mysqli_fetch_assoc($resultado);

  mysqli_stmt_close($stmt);
  mysqli_close($conexion);
}

if (!$jugadorActual) {
  die("Error: Jugador no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <link rel="stylesheet" href="../public/css/estilo.css" />
  <meta charset="UTF-8" />
  <title>FULL STACK FRONTIER - EDITAR JUGADOR</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../public/imagenes/favicon.ico">

  <style>
    * {
      color: #fff;
      font-family: "Jersey 10", sans-serif;
      font-weight: 200;
      text-shadow: 1px 1px #000;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 3rem;
    }

    .campo-formulario {
      margin-bottom: 20px;
    }

    .campo-formulario label {
      display: block;
      margin-bottom: 10px;
      font-size: 1.5rem;
    }

    .campo-formulario input {
      width: 100%;
      padding: 10px;
      background: #333;
      border: 1px solid #fff;
      color: #fff;
      font-size: 1.2rem;
    }

    .botones-formulario {
      text-align: center;
    }

    .botonEditarPersonaje {
      padding: 10px 30px;
      font-size: 1.5rem;
      cursor: pointer;
      background-color: #4CAF50;
      border: none;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .botonEditarPersonaje:hover {
      background-color: #45a049;
      transform: scale(1.1);
    }

    .cancelar {
      background-color: #f44336;
      margin-top: 10px;
    }
  </style>
</head>

<body>
  <div class="editarJugadorDiv">
    <h1>EDITAR JUGADOR</h1>
    <div class="formulario-centro">
      <form action="../controladores/procesar_edicion.php" method="POST">
        <input type="hidden" name="idJugador" value="<?php echo $jugadorActual['idJugador']; ?>">
        <input type="hidden" name="idPuntos" value="<?php echo $jugadorActual['idPuntos']; ?>">

        <div class="campo-formulario">
          <label for="nombreJugador">NOMBRE DEL JUGADOR:</label>
          <input type="text" id="nombreJugador" name="nombreJugador"
            value="<?php echo htmlspecialchars($jugadorActual['nombreJugador']); ?>" required>
        </div>

        <div class="campo-formulario">
          <label for="puntuacion">PUNTUACIÓN:</label>
          <input type="number" id="puntuacion" name="puntuacion"
            value="<?php echo (int)$jugadorActual['numeroPuntos']; ?>" required>
        </div>

        <div class="botones-formulario">
          <button type="submit" name="confirmar_edicion" class="botonEditarPersonaje">CONFIRMAR CAMBIOS</button>
          <br><br>
          <a href="panelControl.php" class="botonEditarPersonaje cancelar">Volver al panel</a>
        </div>
      </form>
    </div>
  </div>
</body>

</html>