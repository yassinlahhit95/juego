(function () {
  const d = document;
  const imagenPrincipal = d.getElementById("imgVisual");
  const entradaOculta = d.getElementById("foto");
  const formulario = d.getElementById("formSeleccion");
  const botones = d.querySelectorAll(".personajes");

  botones.forEach(function (boton) {
    boton.onclick = function () {
      const rutaCompleta = this.getAttribute("data-foto");

      if (imagenPrincipal) {
        imagenPrincipal.src = rutaCompleta;
      }

      if (entradaOculta) {
        entradaOculta.value = rutaCompleta;
      }

      botones.forEach((btn) => btn.classList.remove("seleccionado"));
      this.classList.add("seleccionado");
    };
  });

  if (formulario) {
    formulario.onsubmit = function () {
      try {
        const nombre = document.getElementById('nombre') ? document.getElementById('nombre').value : '';
        if (nombre) localStorage.setItem('playerName', nombre);
        if (entradaOculta && entradaOculta.value) localStorage.setItem('playerFoto', entradaOculta.value);
      } catch (e) {
        console.error("Error al guardar en localStorage:", e);}
      return true;
    };
  }
})();