<?php
session_start();

if (empty($_SESSION['foto']) || empty($_SESSION['nombre'])) {
  header('Location: selecciónPersonajes.php');
  exit;
}
$nombre = $_SESSION['nombre'];
$fotoPath = $_SESSION['foto'];
?>

<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="../public/css/estilo.css" />
  <title>FULL STACK FRONTIER - MAPA PRINCIPAL</title>
  <link rel="stylesheet" href="../public/css/estilo.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../public/imagenes/favicon.ico">

  <style>
    h2 {
      font-size: 2.5rem;
      color: #fff;
      font-weight: 200;
      font-style: normal;
      text-shadow: 2px 2px #000;
    }
  </style>
</head>

<body>

  <div class="indexDiv">
    <div class="jugador-elegido">
      <h2>Bienvenido, <?php echo $nombre; ?></h2>
    </div>

    <button id="boton">
      <img src="<?php echo $fotoPath; ?>" alt="Personaje elegido" />
    </button>

    <div id="coordenadas">X: 0, Y: 0</div>
  </div>

  <script src="../public/js/comunes/controles.js"></script>
  <script src="../public/js/comunes/bucleJuego.js"></script>
  <script src="../public/js/comunes/resolucion.js"></script>
  <script src="../public/js/pages/mapaInicial.js"></script>

</body>

</html>