(function () {
  const boton = document.querySelector("#boton");
  const imagen = boton.querySelector("img");
  const coordenadas = document.querySelector("#coordenadas");
  
  let posicion = { posicionX: 1044, posicionY: 413 };
  const velocidad = 5;

  const objetivos = [
    { posicionX: 800, posicionY: 578, dentro: false, url: "mapaInicial.php" },
    { posicionX: 744, posicionY: 300, accion: "mostrarModal", dentro: false },
  ];

  function actualizar() {
    const teclas = window.teclas || {};
    
    if (teclas.ArrowUp)    posicion.posicionY -= velocidad;
    if (teclas.ArrowDown)  posicion.posicionY += velocidad;
    if (teclas.ArrowLeft)  { posicion.posicionX -= velocidad; imagen.style.transform = "scaleX(-1)"; }
    if (teclas.ArrowRight) { posicion.posicionX += velocidad; imagen.style.transform = "scaleX(1)"; }

    posicion.posicionX = Math.max(0, Math.min(window.innerWidth - boton.offsetWidth, posicion.posicionX));
    posicion.posicionY = Math.max(0, Math.min(window.innerHeight - boton.offsetHeight, posicion.posicionY));

    boton.style.left = `${posicion.posicionX}px`;
    boton.style.top = `${posicion.posicionY}px`;
    coordenadas.textContent = `X: ${Math.round(posicion.posicionX)}, Y: ${Math.round(posicion.posicionY)}`;

    objetivos.forEach(objetivo => {
      const distancia = Math.sqrt(Math.pow(posicion.posicionX - objetivo.posicionX, 2) + Math.pow(posicion.posicionY - objetivo.posicionY, 2));
      const estaDentro = distancia <= 70; 

      if (estaDentro && !objetivo.dentro) {
        objetivo.dentro = true;
        if (objetivo.url) window.location.href = objetivo.url;
        if (objetivo.accion === "mostrarModal" && window.modalAyuda) {
          window.modalAyuda.mostrarModal();
        }
      } else if (!estaDentro) {
        objetivo.dentro = false;
      }
    });
  }

  if (window.gestorBucle) {
    gestorBucle.registrarBucle(actualizar);
  }

  document.addEventListener("click", (e) => {
    if (e.target.id === "botonConfirmar") window.location.href = "peleaAlex.php";
    if (e.target.id === "botonCancelar" && window.modalAyuda) window.modalAyuda.ocultarModal();
  });

  window.ejecutarComprobacionResolucion?.();
})();