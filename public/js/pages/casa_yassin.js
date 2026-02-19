(function () {
  const boton = document.querySelector("#boton");
  const imagen = boton.querySelector("img");
  const coordenadas = document.querySelector("#coordenadas");
  const modalPersonalizado = document.querySelector("#modalPersonalizado");
  const botonConfirmar = document.querySelector("#botonConfirmar");
  const botonCancelar = document.querySelector("#botonCancelar");

  let posicionX = 1117;
  let posicionY = 433;
  const velocidad = 5;

  const objetivos = [
    { posicionX: 702, posicionY: 600, dentro: false, url: "mapaInicial.php" },
    { posicionX: 467, posicionY: 283, accion: "mostrarModal", dentro: false },
  ];

  function actualizar() {
    if (window.teclas.ArrowUp) posicionY -= velocidad;
    if (window.teclas.ArrowDown) posicionY += velocidad;
    if (window.teclas.ArrowLeft) {
      posicionX -= velocidad;
      imagen.style.transform = "scaleX(-1)";
    }
    if (window.teclas.ArrowRight) {
      posicionX += velocidad;
      imagen.style.transform = "scaleX(1)";
    }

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
      const estaDentro = Math.abs(posicionX - objetivo.posicionX) <= 100 && Math.abs(posicionY - objetivo.posicionY) <= 100;
      if (estaDentro && !objetivo.dentro) {
        objetivo.dentro = true;
        if (objetivo.url) window.location.href = objetivo.url;
        if (objetivo.accion === "mostrarModal") window.modalAyuda.mostrarModal();
      }
      if (!estaDentro && objetivo.dentro) objetivo.dentro = false;
    });
  }

  gestorBucle.registrarBucle(actualizar);

  if (botonConfirmar) botonConfirmar.addEventListener("click", () => (window.location.href = "peleaYassin.php"));
  if (botonCancelar) botonCancelar.addEventListener("click", () => window.modalAyuda.ocultarModal());

  window.ejecutarComprobacionResolucion();
})();