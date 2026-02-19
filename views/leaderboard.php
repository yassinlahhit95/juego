<?php
require_once '../Modelo/DB.php';

// جلب البيانات من الدوال
$scores = listarPuntuacion(20);
$totalJugadores = obtenerTotalJugadores();
$sumaPuntos = obtenerSumaPuntos();
$ultimoJugador = obtenerUltimoJugador();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FULL STACK FRONTIER - TABLA DE PUNTUACIONES</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../public/imagenes/favicon.ico">

  
  <link rel="stylesheet" href="../public/css/estilo.css" />

  <style>
    * {
      font-weight: 200;
      font-style: normal;
      text-shadow: 1px 1px #000;
      box-sizing: border-box;
      color: #fff;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: "Jersey 10", sans-serif;
      overflow-y: auto;
    }

    .stats-container {
      display: flex;
      justify-content: center;
      gap: 20px;
      padding: 20px;
      flex-wrap: wrap;
    }

    .stat-box {
      background: rgba(78, 59, 49, 0.9);
      border: 2px solid #4caf50;
      padding: 15px 25px;
      border-radius: 10px;
      text-align: center;
      min-width: 220px;
      box-shadow: 3px 3px rgba(0,0,0,0.5);
    }

    .stat-box h2 {
      margin: 0;
      font-size: 1.2rem;
      color: #4caf50;
      text-transform: uppercase;
    }

    .stat-box p {
      margin: 5px 0 0;
      font-size: 2rem;
    }

    .leaderboardDiv {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px 40px 100px 40px; 
    }

    .table-wrapper {
        width: 100%;
        max-width: 800px;
    }

    .btn-volver-fixed {
      position: fixed;
      bottom: 20px;
      left: 20px;
      z-index: 9999;
      width: auto;
      min-width: 180px;
      font-size: 2.5rem;
      color: #fff;
      text-transform: uppercase;
      padding: 10px 20px;
      border-radius: 10px;
      border: 2px solid #4caf50;
      background: #4E3B31f0;
      box-shadow: 3px 3px #4caf50;
      cursor: pointer;
      font-family: "Jersey 10", sans-serif;
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }

    .btn-volver-fixed:hover {
      color: #4caf50;
      transition: 0.2s linear;
      background: #3a2b24;
    }

    .btn-volver-fixed:active {
      box-shadow: none;
      transform: translate(3px, 3px);
    }
  </style>
</head>

<body>
  <?php 
    $atributosDatos = '';
    $requisitosExtra = '';
    include './partials/bloqueador_resolucion.php';
    unset($atributosDatos, $requisitosExtra); 
    include __DIR__ . '/partials/player_info.php'; 
  ?>

  <div class="leaderboardDiv">
    
    <div class="stats-container">
        <div class="stat-box">
            <h2>Total Jugadores</h2>
            <p><?php echo $totalJugadores; ?></p>
        </div>
        
        <div class="stat-box">
            <h2>Suma Puntos</h2>
            <p><?php echo number_format($sumaPuntos); ?></p>
        </div>

        <div class="stat-box" style="border-color: #ff9800;">
            <h2 style="color: #ff9800;">Último Jugador</h2>
            <p style="font-size: 1.5rem;"><?php echo htmlspecialchars(strtoupper($ultimoJugador)); ?></p>
        </div>
    </div>

    <div class="table-wrapper" aria-label="Tabla de puntuaciones">
      <table>
        <thead>
          <tr>
            <th>Posición</th>
            <th>Nombre del Jugador</th>
            <th>Puntos</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (empty($scores)) {
            echo '<tr><td colspan="3">No hay puntuaciones todavía.</td></tr>';
          } else {
            $pos = 1;
            foreach ($scores as $row) {
              echo '<tr>';
              echo '<td>' . $pos++ . '</td>';
              echo '<td>' . htmlspecialchars(strtoupper($row['nombreJugador'])) . '</td>';
              echo '<td>' . (int)$row['numeroPuntos'] . '</td>';
              echo '</tr>';
            }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <button class="btn-volver-fixed" onclick="window.location.href='../index.html'">
    <- Volver
  </button>

  <script src="../public/js/comunes/resolucion.js"></script>
  <script src="../public/js/pages/leaderboard.js"></script>
</body>
</html>