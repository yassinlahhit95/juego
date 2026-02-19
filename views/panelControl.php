<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header('Location: selecciónPersonajes.php');
  exit();
}

require_once '../Modelo/DB.php';

// استقبال نوع الترتيب من الرابط، الافتراضي هو النقاط (puntos)
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'puntos';

// استدعاء الدالة مع تمرير نوع الترتيب (تأكد من تحديث الدالة في DB.php كما شرحنا سابقاً)
$scores = listarPuntuacion(20, $sort);

?>
<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="../public/css/estilo.css" />
  <meta charset="UTF-8" />
  <title>FULL STACK FRONTIER - TABLA DE PUNTUACIONES</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">

  <style>
    * {
      color: #fff;
      font-family: "Jersey 10", sans-serif;
      font-weight: 200;
      font-style: normal;
      text-shadow: 1px 1px #000;
    }

    h1,
    h3 {
      text-align: center;
    }

    .ordenar-container {
      text-align: center;
      margin-bottom: 20px;
    }

    .btn-orden {
      background: #4E3B31f0;
      border: 1px solid #4caf50;
      padding: 5px 15px;
      cursor: pointer;
      font-size: 1.2rem;
      margin: 0 5px;
    }

    .btn-orden.active {
      background: #4caf50;
      box-shadow: 0 0 5px #4caf50;
    }

    /* CONTENEDOR DE BOTONES - FIJO EN LA PARTE INFERIOR */
    .contenedor-panel {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      display: flex;
      justify-content: center;
      gap: 200px;
      padding: 20px 0;
      z-index: 1000;
    }

    .cerrar-sesion {
      width: 250px;
      font-size: 2.5rem;
      color: #fff;
      text-transform: uppercase;
      padding: 10px 20px;
      border-radius: 10px;
      border: 2px solid #4caf50;
      background: #4E3B31f0;
      box-shadow: 3px 3px #4caf50;
      cursor: pointer;
      font-weight: 200;
      text-shadow: 1px 1px #000;
    }

    .cerrar-sesion.borrar {
      border-color: #f44336;
      box-shadow: 3px 3px #f44336;
    }

    .cerrar-sesion:active {
      box-shadow: none;
      transform: translate(3px, 3px);
    }

    .cerrar-sesion:hover {
      color: #4caf50;
      transition: 0.2s linear;
    }

    .cerrar-sesion.borrar:hover {
      color: #f44336;
    }

    body {
      padding-bottom: 150px;
    }

    table {
      width: 90%;
      margin: 0 auto;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 10px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      text-align: center;
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

  <?php $atributosDatos = '';
  $requisitosExtra = '';
  include './partials/bloqueador_resolucion.php';
  unset($atributosDatos, $requisitosExtra); ?>
  <?php include __DIR__ . '/partials/player_info.php'; ?>

  <div class="leaderboardAdminDiv">
    <div class="table-wrapper" aria-label="Tabla de puntuaciones">
      <h1>Bienvenido, Administrador</h1>
      <h3>Aquí puedes ver las estadísticas globales.</h3>

      <div class="ordenar-container">
        <span>ORDENAR POR: </span>
        <button class="btn-orden <?php echo $sort == 'puntos' ? 'active' : ''; ?>" onclick="window.location.href='panelControl.php?sort=puntos'">Puntos</button>
        <button class="btn-orden <?php echo $sort == 'fecha' ? 'active' : ''; ?>" onclick="window.location.href='panelControl.php?sort=fecha'">Fecha</button>
      </div>

      <table>
        <thead>
          <tr>
            <th>Posición</th>
            <th>Nombre del Jugador</th>
            <th>Puntos</th>
            <th>Fecha Creación</th>
            <th>Borrar</th>
            <th>Editar</th>
          </tr>
        </thead>
        <tbody>

          <?php
          if (empty($scores)) {
            echo '<tr><td colspan="6">No hay puntuaciones todavía.</td></tr>';
          } else {
            $pos = 1;
            foreach ($scores as $row) {
              $idJ = $row['idJugador'];
              $idP = $row['idPuntos'];
              $fecha = date("d/m/Y", strtotime($row['fecha_creacion']));

              echo '<tr>';
              echo '<td>' . $pos++ . '</td>';
              echo '<td>' . htmlspecialchars(strtoupper($row['nombreJugador'])) . '</td>';
              echo '<td>' . (int)$row['numeroPuntos'] . '</td>';
              echo '<td>' . $fecha . '</td>';
              echo '<td><a href="../controladores/borrar.php?idJugador=' . $idJ . '&idPuntos=' . $idP . '" onclick="return confirm(\'¿Estás seguro?\')" style="color:#f44336;"><i class="fas fa-trash"></i></a></td>';
              echo '<td><a href="./editarJugador.php?id=' . $idJ . '" style="color:#4caf50;"><i class="fas fa-edit"></i></a></td>';
              echo '</tr>';
            }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="contenedor-panel">
    <button class="cerrar-sesion" onclick="window.location.href='../controladores/cerrar.php'">
      Cerrar Sesión
    </button>
  </div>
  <script src="../public/js/comunes/resolucion.js"></script>
  <script src="../public/js/pages/leaderboard.js"></script>
</body>
</html>