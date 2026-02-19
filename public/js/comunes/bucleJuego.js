(function () {
  let enEjecucion = false;
  let idSolicitudAnimacion = null;
  let funcionActualizar = null;

  function registrarBucle(fn) {
    funcionActualizar = fn;
  }

  function iniciarJuego() {
    if (!enEjecucion) {
      enEjecucion = true;
      bucle();
    }
  }

  function detenerJuego() {
    enEjecucion = false;
    if (idSolicitudAnimacion) {
      cancelAnimationFrame(idSolicitudAnimacion);
      idSolicitudAnimacion = null;
    }
  }

  function bucle() {
    if (!enEjecucion) return;

    const modal = document.querySelector("#modalPersonalizado");
    if (modal && modal.style.display === "block") {
      idSolicitudAnimacion = requestAnimationFrame(bucle);
      return;
    }

    if (typeof funcionActualizar === "function") funcionActualizar();

    idSolicitudAnimacion = requestAnimationFrame(bucle);
  }

  window.gestorBucle = {
    registrarBucle,
    iniciarJuego,
    detenerJuego,
    estaActivo: () => enEjecucion,
  };
  window.gameLoopManager = window.gestorBucle;
})();