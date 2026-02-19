(function () {
  const boton = document.querySelector("#boton");
  const imagen = boton.querySelector("img");
  const coordenadas = document.querySelector("#coordenadas");

  let posicionX = 684;
  let posicionY = 620;
  const velocidad = 5;

  const objetivos = [
    { posicionX: 1112, posicionY: 0, dentro: false, url: "mapaInicial.php" },
        { posicionX: 684, posicionY: 320, dentro: false, url: "ultimaPagina.php" },

  ];

  function actualizar() {
    if (window.teclas.ArrowUp) posicionY -= velocidad;
    if (window.teclas.ArrowDown) posicionY += velocidad;
    if (window.teclas.ArrowLeft) { posicionX -= velocidad; imagen.style.transform = "scaleX(-1)"; }
    if (window.teclas.ArrowRight) { posicionX += velocidad; imagen.style.transform = "scaleX(1)"; }

    const anchoVentana = window.innerWidth;
    const altoVentana = window.innerHeight;
    const rectanguloBoton = boton.getBoundingClientRect();
    const anchoBoton = rectanguloBoton.width;
    const altoBoton = rectanguloBoton.height;

    posicionX = Math.max(0, posicionX);
    posicionY = Math.max(0, posicionY);
    posicionX = Math.min(anchoVentana - anchoBoton, posicionX);
    posicionY = Math.min(altoVentana - altoBoton, posicionY);

    boton.style.left = posicionX + "px";
    boton.style.top = posicionY + "px";
    coordenadas.textContent = `X: ${Math.round(posicionX)}, Y: ${Math.round(posicionY)}`;

    objetivos.forEach((objetivo) => {
      const estaDentro = Math.abs(posicionX - objetivo.posicionX) <= 70 && Math.abs(posicionY - objetivo.posicionY) <= 70;
      if (estaDentro && !objetivo.dentro) {
        objetivo.dentro = true;
        if (objetivo.url) window.location.href = objetivo.url;
        if (objetivo.accion === "mostrarModal") window.modalAyuda.mostrarModal();
      }
      if (!estaDentro && objetivo.dentro) objetivo.dentro = false;
    });
  }

  gestorBucle.registrarBucle(actualizar);
  window.ejecutarComprobacionResolucion();
})();