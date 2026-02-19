<?php
session_start();

if (empty($_SESSION['foto']) || empty($_SESSION['nombre'])) {
    header('Location: selecciónPersonajes.php');
    exit;
}

$nombre = $_SESSION['nombre'];
$fotoPath = str_replace('../', '../', $_SESSION['foto']);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FULL STACK FRONTIER - Pelea Yassin LAHHIT</title>
    <link rel="stylesheet" href="../public/css/pages/stylesPeleas.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
      <link rel="icon" type="image/png" href="../public/imagenes/favicon.ico">

    <style>
        .habilidad {
            display: block;
            margin: 8px 0;
            cursor: pointer;
            padding: 8px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
            transition: 0.1s;
        }

        .habilidad:active {
            transform: scale(0.98);
        }

        #preguntaContainer {
            visibility: hidden;
        }
    </style>
</head>

<body>
    <?php include './partials/player_info.php'; ?>

    <div class="contenedor">
        <div class="izquierda">
            <h1><?php echo $nombre; ?></h1>
            <div class="barraVida">
                <div class="barraVidaFondo">
                    <div class="barraVidaRelleno" id="vidaJugadorBar" style="width:100%"></div>
                </div>
                <div class="barraVidaTexto" id="vidaJugadorTexto">100 / 100</div>
            </div>
            <div class="jugador">
                <img src="<?php echo $fotoPath; ?>" id="imgJugador" alt="Foto jugador">
                <div class="habilidades">
                    <label class="habilidad"><input type="radio" value="0" name="habilidad" /> <span>Opción A</span></label>
                    <label class="habilidad"><input type="radio" value="1" name="habilidad" /> <span>Opción B</span></label>
                    <label class="habilidad"><input type="radio" value="2" name="habilidad" /> <span>Opción C</span></label>
                </div>
            </div>
        </div>

        <div class="centro">
            <img src="../public/imagenes/Street_Fighter_VS_logo.png" id="logoVS">
            <div class="historial" id="historialBox">¡Dale a Empezar!</div>
            <button class="empezar" id="btnEmpezar"> Empezar </button>
            <button class="atacar" id="atacar"> ATACAR </button>
        </div>

        <div class="derecha">
            <h1> Yassin LAHHIT</h1>
            <div class="barraVida">
                <div class="barraVidaFondo">
                    <div class="barraVidaRelleno" id="vidaEnemigoBar" style="width:100%"></div>
                </div>
                <div class="barraVidaTexto" id="vidaEnemigoTexto">100 / 100</div>
            </div>
            <div class="enemigo">
                <img src="../public/imagenes/enemigos/yassin.gif" id="imgEnemigo">
                <div id="preguntaContainer">
                    <div id="preguntaTexto">---</div>
                    <div id="opciones">
                        <div id="opcion1Texto">---</div>
                        <div id="opcion2Texto">---</div>
                        <div id="opcion3Texto">---</div>
                    </div>
                    <div id="contador" style="font-size: 2.5rem; color: #ffcc00;">15s</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const vidaMax = 100;
        let vidaJugador = 100,
            vidaEnemigo = 100;
        let preguntaActual = null,
            contadorInterval = null;
        let preguntasUsadas = []; 

        const btnEmpezar = document.getElementById('btnEmpezar');
        const btnAtacar = document.getElementById('atacar');
        const divHistorial = document.getElementById('historialBox');

        window.peleaStart = Date.now();

        function añadirTiempoPelea() {
            const start = window.peleaStart || Date.now();
            const elapsed = Math.round((Date.now() - start) / 1000);
            const totalPrev = parseInt(localStorage.getItem('tiempo_pelea_total') || '0', 10);
            const totalNew = totalPrev + elapsed;
            localStorage.setItem('tiempo_pelea_total', String(totalNew));
            return totalNew;
        }

        function todasVencidas() {
            return localStorage.getItem('vencido_alex') === 'true' && localStorage.getItem('vencido_yassin') === 'true' && localStorage.getItem('vencido_final') === 'true';
        }

        function submitScoreAndRedirect() {
            const nombre = localStorage.getItem('playerName') || 'Jugador';
            const total = parseInt(localStorage.getItem('tiempo_pelea_total') || '0', 10);
            const puntos = Math.max(0, 1000 - total);
            const body = `nombre=${encodeURIComponent(nombre)}&puntos=${encodeURIComponent(puntos)}`;
            fetch('../controladores/score.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body
                })
                .then(() => {
                    window.location.href = 'leaderboard.php';
                })
                .catch(() => {
                    window.location.href = 'leaderboard.php';
                });
        }

const preguntas = [
    {
        q: "¿Qué método se usa para imprimir algo en la consola del navegador?",
        options: ["print()", "console.log()", "alert()"],
        correct: 1
    },
    {
        q: "¿Cómo se declara una variable que no puede cambiar su valor?",
        options: ["var", "let", "const"],
        correct: 2
    },
    {
        q: "¿Qué operador se usa para comparar si dos valores son iguales en valor y tipo?",
        options: ["==", "=", "==="],
        correct: 2
    },
    {
        q: "¿Cuál es el resultado de la operación `\"5\" + 2` en JavaScript?",
        options: ["7", "\"52\"", "Error"],
        correct: 1
    },
    {
        q: "¿Cómo se escribe un comentario de una sola línea?",
        options: ["Comment", "// comentario", "/* comentario */"],
        correct: 1
    },
    {
        q: "¿Qué función se usa para convertir un string a un número entero?",
        options: ["Number()", "parseInt()", "String()"],
        correct: 1
    },
    {
        q: "¿Cómo se accede a la propiedad 'nombre' de un objeto llamado 'persona'?",
        options: ["persona(nombre)", "persona->nombre", "persona.nombre"],
        correct: 2
    },
    {
        q: "¿Cuál de estos NO es un tipo de dato primitivo?",
        options: ["string", "boolean", "array"],
        correct: 2
    },
    {
        q: "¿Qué método añade un elemento al final de un array?",
        options: ["push()", "pop()", "shift()"],
        correct: 0
    },
    {
        q: "¿Qué palabra clave se usa para definir una función?",
        options: ["def", "function", "func"],
        correct: 1
    },
    {
        q: "¿Qué devuelve el operador `typeof` al aplicarlo a `null`?",
        options: ["\"null\"", "\"object\"", "\"undefined\""],
        correct: 1
    },
    {
        q: "¿Cuál es el resultado lógico de `!false`?",
        options: ["false", "true", "undefined"],
        correct: 1
    },
    {
        q: "¿Cómo se declara una variable con ámbito de bloque (block scope)?",
        options: ["var", "let", "static"],
        correct: 1
    },
    {
        q: "¿Qué método de array elimina el último elemento y lo devuelve?",
        options: ["shift()", "pop()", "slice()"],
        correct: 1
    },
    {
        q: "¿Cuál es la forma correcta de escribir una función de flecha (arrow function)?",
        options: ["function => {}", "() => {}", "arrow function() {}"],
        correct: 1
    },
    {
        q: "¿Qué método se usa para convertir un objeto a una cadena JSON?",
        options: ["JSON.stringify()", "JSON.parse()", "JSON.toPath()"],
        correct: 0
    },
    {
        q: "¿Qué método se usa para seleccionar un elemento del DOM por su ID?",
        options: ["getElementByClass()", "querySelector()", "getElementById()"],
        correct: 2
    },
    {
        q: "¿Cómo se convierte un string a número decimal?",
        options: ["parseInt()", "parseFloat()", "Number.parse()"],
        correct: 1
    },
    {
        q: "¿Qué método se usa para ejecutar una función después de un tiempo determinado?",
        options: ["setTimeout()", "setInterval()", "wait()"],
        correct: 0
    },
    {
       q: "¿Cuál es el resultado de `10 > 5`?",
        options: ["true", "false", "null"],
        correct: 0
    }
];

        function actualizarBarras() {
            document.getElementById('vidaJugadorBar').style.width = (vidaJugador / vidaMax) * 100 + '%';
            document.getElementById('vidaEnemigoBar').style.width = (vidaEnemigo / vidaMax) * 100 + '%';
            document.getElementById('vidaJugadorTexto').innerText = vidaJugador + ' / ' + vidaMax;
            document.getElementById('vidaEnemigoTexto').innerText = vidaEnemigo + ' / ' + vidaMax;
        }

        function obtenerPreguntaNoRepetida() {
            const preguntasDisponibles = preguntas.filter((_, index) => !preguntasUsadas.includes(index));

            if (preguntasDisponibles.length === 0) {
                preguntasUsadas = [];
                return preguntas[Math.floor(Math.random() * preguntas.length)];
            }

            const indicePregunta = Math.floor(Math.random() * preguntasDisponibles.length);
            const pregunta = preguntasDisponibles[indicePregunta];

            const indiceGlobal = preguntas.indexOf(pregunta);
            preguntasUsadas.push(indiceGlobal);

            return pregunta;
        }

        function mostrarPregunta() {
            document.getElementsByName("habilidad").forEach(r => r.checked = false);
            preguntaActual = obtenerPreguntaNoRepetida();

            document.getElementById('preguntaTexto').innerText = preguntaActual.q;
            document.getElementById('opcion1Texto').innerText = "A) " + preguntaActual.options[0];
            document.getElementById('opcion2Texto').innerText = "B) " + preguntaActual.options[1];
            document.getElementById('opcion3Texto').innerText = "C) " + preguntaActual.options[2];

            let tiempo = 15;
            document.getElementById('contador').innerText = tiempo + "s";

            clearInterval(contadorInterval);
            contadorInterval = setInterval(() => {
                tiempo--;
                document.getElementById('contador').innerText = tiempo + "s";
                if (tiempo <= 0) {
                    logicAtaque();
                }
            }, 1000);
        }

        function logicAtaque() {
            clearInterval(contadorInterval);

            const radio = document.querySelector('input[name="habilidad"]:checked');
            let valor = radio ? parseInt(radio.value) : -1;

            if (valor === preguntaActual.correct) {
                vidaEnemigo = Math.max(0, vidaEnemigo - 20);
                divHistorial.innerHTML += `<div style="color:lime">• ¡Golpe directo! (-20 HP)</div>`;
            } else {
                vidaJugador = Math.max(0, vidaJugador - 20);
                divHistorial.innerHTML += `<div style="color:#ff4444">• ¡Te han golpeado! (-20 HP)</div>`;
            }

            actualizarBarras();
            divHistorial.scrollTop = divHistorial.scrollHeight;

            if (vidaEnemigo <= 0 || vidaJugador <= 0) {
                setTimeout(() => {
                    añadirTiempoPelea();
                    if (vidaEnemigo <= 0) {
                        alert("¡Ganaste!");
                        localStorage.setItem('vencido_yassin', 'true');
                        if (todasVencidas()) {
                            submitScoreAndRedirect();
                        } else {
                            window.location.href = 'mapaInicial.php';
                        }
                    } else {
                        alert("¡Perdiste!");
                        preguntasUsadas = [];
                        location.reload();
                    }
                }, 100);
            } else {
                setTimeout(mostrarPregunta, 600); 
            }
        }

        btnEmpezar.onclick = () => {
            btnEmpezar.style.display = 'none';
            btnAtacar.style.display = 'inline-block';
            document.getElementById('preguntaContainer').style.visibility = 'visible';
            divHistorial.innerHTML = "• Batalla iniciada.<br>";
            preguntasUsadas = []; 
            mostrarPregunta();
        };

        btnAtacar.onclick = logicAtaque;

        (function() {
            const n = localStorage.getItem('playerName'),
                f = localStorage.getItem('playerFoto');
            if (n) document.getElementById('nombreJugador').innerText = n;
            if (f) document.getElementById('imgJugador').src = f;
        })();
    </script>
</body>

</html>