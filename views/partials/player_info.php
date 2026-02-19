<?php
$nombreJugador = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : '';
$fotoJugador = isset($_SESSION['foto']) ? $_SESSION['foto'] : '';
?>
<div id="player-info"
  style="display:none;"
  data-nombre="<?php echo $nombreJugador; ?>"
  data-foto="<?php echo $fotoJugador; ?>">

</div>
<script>
  window.jugador = window.jugador || {};
  window.jugador.nombre = <?php echo $nombreJugador; ?>;
  window.jugador.foto = <?php echo $fotoJugador; ?>;
</script>