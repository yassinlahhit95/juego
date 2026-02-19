(function () {
  window.teclas = window.teclas || {
    ArrowUp: false,
    ArrowDown: false,
    ArrowLeft: false,
    ArrowRight: false,
  };
  window.keys = window.teclas;

  function alPresionar(e) {
    if (window.teclas.hasOwnProperty(e.key)) window.teclas[e.key] = true;
  }
  function alSoltar(e) {
    if (window.teclas.hasOwnProperty(e.key)) window.teclas[e.key] = false;
  }

  window.addEventListener("keydown", alPresionar);
  window.addEventListener("keyup", alSoltar);
})();