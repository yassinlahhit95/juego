(function () {
  const boton = document.querySelector("#boton");
  const imagen = boton.querySelector("img");
  const coordenadas = document.querySelector("#coordenadas");
  const botonConfirmar = document.querySelector("#botonConfirmar");
  const botonCancelar = document.querySelector("#botonCancelar");

  let posicionX = 692;
  let posicionY = 540;
  const velocidad = 5;

  const objetivos = [
    { posicionX: 344, posicionY: 264, dentro: false, url: "casa_alex.php" },
    { posicionX: 1040, posicionY: 258, dentro: false, url: "casa_yassin.php" },
    { posicionX: 692, posicionY: 0, dentro: false, url: "casa_final.php" },
  
  ];

  const urlToFlag = {
    "casa_alex.php": "vencido_alex",
    "casa_yassin.php": "vencido_yassin",
    "casa_final.php": "vencido_final"
  };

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
      const estaDentro = Math.abs(posicionX - objetivo.posicionX) <= 60 && Math.abs(posicionY - objetivo.posicionY) <= 60;
      if (estaDentro && !objetivo.dentro) {
        objetivo.dentro = true;
        if (objetivo.url) {
          const flagKey = urlToFlag[objetivo.url];
          if (!flagKey || localStorage.getItem(flagKey) !== 'true') {
            window.location.href = objetivo.url;
          }
        }
        if (objetivo.accion === "mostrarModal") window.modalAyuda.mostrarModal();
      }
      if (!estaDentro && objetivo.dentro) objetivo.dentro = false;
    });
  }

  gestorBucle.registrarBucle(actualizar);

  if (botonConfirmar) botonConfirmar.addEventListener("click", () => (window.location.href = "selecciónPersonajes.php"));
  if (botonCancelar) botonCancelar.addEventListener("click", () => window.modalAyuda.ocultarModal());

  window.ejecutarComprobacionResolucion();
})();