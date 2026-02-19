(function () {
  function mostrarModal(selector = "#modalPersonalizado") {
    const el = document.querySelector(selector);
    if (!el) return;
    el.style.display = "block";
  }

  function ocultarModal(selector = "#modalPersonalizado") {
    const el = document.querySelector(selector);
    if (!el) return;
    el.style.display = "none";
  }

  window.modalAyuda = { mostrarModal, ocultarModal };
  window.modalHelper = window.modalAyuda;
})();
