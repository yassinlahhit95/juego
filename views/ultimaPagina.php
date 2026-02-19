<?php
session_start();

if (empty($_SESSION['foto']) || empty($_SESSION['nombre'])) {
  header('Location: selecciónPersonajes.php');
  exit;
}

$nombre = $_SESSION['nombre'];
$fotoPath = str_replace('../', '../', $_SESSION['foto']);

?>

<!DOCTYPE html>
<html>

<head>
  <title>FULL STACK FRONTIER - CASA PROFESORES</title>
  <link rel="stylesheet" href="../public/css/estilo.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="../public/imagenes/favicon.ico">


  <style>
    h2 {
      font-size: 2.5rem;
      color: #fff;
      font-family: "Jersey 10", sans-serif;
      font-weight: 200;
      font-style: normal;
      text-shadow: 2px 2px #000;
    }
  </style>

</head>

<body>

  <?php $atributosDatos = 'style="display: none;"';
  $requisitosExtra = '';
  include __DIR__ . '/partials/bloqueador_resolucion.php';
  unset($atributosDatos, $requisitosExtra); ?>
  <?php include __DIR__ . '/partials/player_info.php'; ?>


  <div class="enemigoFinalDiv">
    <div class="jugador-elegido">
      <h2>Bienvenido, <?php echo $nombre; ?></h2>
    </div>
    <button id="boton">
      <img src="<?php echo $fotoPath; ?>" alt="Personaje elegido" style="width: 100px; pointer-events: none;" />
    </button>
    <div id="coordenadas"></div>
    <div id="mensaje"></div>

    <div class="enemigoDiv"></div>
    <div id="modalEnemigoFinal">
      <div id="modalPersonalizado">
        <div id="modalImage"></div>
        <div id="modalButtons">
          <button id="botonConfirmar">Ejecutar Desafío</button>
          <button id="botonCancelar">Huir</button>
        </div>
      </div>
    </div>
  </div>

  <script src="../public/js/comunes/controles.js"></script>
  <script src="../public/js/comunes/bucleJuego.js"></script>
  <script src="../public/js/comunes/resolucion.js"></script>
  <script src="../public/js/comunes/modal.js"></script>
  <script src="../public/js/pages/ultimaPagina.js"></script>


</body>

</html>