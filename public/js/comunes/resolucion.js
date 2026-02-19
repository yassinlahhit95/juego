(function () {
  function comprobarResolucion() {
    const ancho = window.innerWidth;
    const alto = window.innerHeight;
    const textoAncho = document.getElementById("ancho-actual");
    const textoAlto = document.getElementById("alto-actual");
    const bloqueador = document.getElementById("bloqueador-resolucion");

    const anchoMinimoPorDefecto = 1520;
    const anchoMaximoPorDefecto = 1540;
    const altoMinimoPorDefecto = 730;

    const anchoMinimo = bloqueador && bloqueador.dataset && bloqueador.dataset.widthMin ? parseInt(bloqueador.dataset.widthMin, 10) : anchoMinimoPorDefecto;
    const anchoMaximo = bloqueador && bloqueador.dataset && bloqueador.dataset.widthMax ? parseInt(bloqueador.dataset.widthMax, 10) : anchoMaximoPorDefecto;
    const altoMinimo = bloqueador && bloqueador.dataset && bloqueador.dataset.heightMin ? parseInt(bloqueador.dataset.heightMin, 10) : altoMinimoPorDefecto;

    if (textoAncho) textoAncho.textContent = ancho + "px";
    if (textoAlto) textoAlto.textContent = alto + "px";

    const requisitos = document.getElementById('requisitos-resolucion');
    if (requisitos) {
      requisitos.innerHTML = `Este juego requiere un ancho aproximado entre <strong>${anchoMinimo}px</strong> y <strong>${anchoMaximo}px</strong> y un alto mínimo de <strong>${altoMinimo}px</strong>.`;
    }

    if (ancho >= anchoMinimo && ancho <= anchoMaximo && alto >= altoMinimo) {
      if (bloqueador) bloqueador.style.display = "none";
      if (window.gestorBucle && window.gestorBucle.iniciarJuego)
        window.gestorBucle.iniciarJuego();
    } else {
      if (bloqueador) bloqueador.style.display = "flex";
      if (window.gestorBucle && window.gestorBucle.detenerJuego)
        window.gestorBucle.detenerJuego();
    }
  }

  window.addEventListener("resize", comprobarResolucion);
  window.ejecutarComprobacionResolucion = comprobarResolucion;
  window.runInitialResolutionCheck = window.ejecutarComprobacionResolucion;
  comprobarResolucion();
})();