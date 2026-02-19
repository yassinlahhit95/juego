<?php
$atributos = isset($atributosDatos) ? $atributosDatos : '';
$extra = isset($requisitosExtra) ? $requisitosExtra : '';
?>
<div id="bloqueador-resolucion" <?php echo $atributos; ?>>
  <div id="contenido-bloqueador">
    <h2>Resolución de pantalla insuficiente</h2>
    <p id="requisitos-resolucion"><?php echo $extra; ?></p>
    <p>Tu resolución actual: <span id="ancho-actual"></span> x <span id="alto-actual"></span></p>
    <p>Por favor, ajusta el tamaño de tu ventana o navegador.</p>
  </div>
</div>
