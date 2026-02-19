<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Full Stack Frontier - Seleccion Personajes</title>
    <link rel="stylesheet" href="../public/css/estilo.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
      <link rel="icon" type="image/png" href="../public/imagenes/favicon.ico">


    <style>
      body {
        font-size: 1.5rem;
        font-family: "Jersey 10", sans-serif;
        font-weight: 200;
        font-style: normal;
        text-shadow: 1px 1px #000;
      }

      /* تنسيقات إضافية للحقول الجديدة لضمان تناسق المظهر */
      .boxJugador input, .boxJugador select {
        display: block;
        width: 100%;
        margin-bottom: 10px;
        padding: 5px;
        font-family: "Jersey 10", sans-serif;
        font-size: 1.2rem;
        background-color: rgba(78, 59, 49, 0.8);
        color: white;
        border: 1px solid #4caf50;
      }

      .confirm {
        width: 100%;
        font-size: 3.5rem;
        color: #fff;
        text-transform: uppercase;
        padding: 10px 20px;
        border-radius: 10px;
        border: 2px solid #4caf50;
        background: #4E3B31f0;
        box-shadow: 3px 3px #4caf50;
        cursor: pointer;
        margin: 20px 0;
        margin-right: 75px;
        font-family: "Jersey 10", sans-serif;
        font-weight: 200;
        font-style: normal;
        text-shadow: 1px 1px #000;
      }

      .confirm:active {
        box-shadow: none;
        transform: translate(3px, 3px);
      }

      .confirm:hover {
        color: #4caf50;
        transition: 0.2s linear;
      }
    </style>
  </head>
  <body>

    <div class="contenedorDatosInicio">
      <form id="formSeleccion" action="../controladores/comprobacionDatos.php" method="post">

      <h1>Elige tu jugador</h1>

      <div class="contenidoCentral">
        <div class="boxJugador">
          <h2>Introduce tus datos</h2>

          <?php if(isset($_SESSION['error'])): ?>
              <p style="color: red; font-weight: bold; margin-bottom: 10px;">
                <?php echo $_SESSION['error']; ?>
              </p>
              <?php unset($_SESSION['error']);?>
          <?php endif; ?>

          <input type="text" name="nombre" id="nombre" placeholder="Nombre"  />
          <input type="password" name="password" id="password" placeholder="Contraseña"  />
          
          <input type="number" name="edad" id="edad" placeholder="Edad" min="1" max="100"  />
          
          <select name="genero" id="genero">
              <option value="" disabled selected>Selecciona Género</option>
              <option value="Masculino">Masculino</option>
              <option value="Femenino">Femenino</option>
              <option value="Otro">Otro</option>
          </select>

        </div>

        <div class="boxPersonajes">
          <h2>Selecciona un personaje</h2>

          <div class="filaPersonajes">
            <button type="button" class="personajes" data-foto="../public/imagenes/personajes/personaje7.gif">
              <img src="../public/imagenes/personajes/personaje7.gif" />
            </button>
            <button type="button" class="personajes" data-foto="../public/imagenes/personajes/pl3.gif">
              <img src="../public/imagenes/personajes/pl3.gif" />
            </button>
            <button type="button" class="personajes" data-foto="../public/imagenes/personajes/personaje3.gif">
              <img src="../public/imagenes/personajes/personaje3.gif" />
            </button>
            <button type="button" class="personajes" data-foto="../public/imagenes/personajes/personaje4.gif">
              <img src="../public/imagenes/personajes/personaje4.gif" />
            </button>
          </div>

          <div class="boxConfirmar">
            <button type="submit" class="confirm" name="confirmar" id="confirm" value="1">Confirmar</button>
          </div>

        </div>
      </div>

      <input type="hidden" name="foto" id="foto" value="../public/imagenes/personajes/personaje3.gif" />

      </form>
    </div>

    <script src="../public/js/pages/seleccionPersonajes.js"></script>
  </body>
</html>