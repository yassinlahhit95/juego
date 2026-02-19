<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FULL STACK FRONTIER - Desarrolladores </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        * {
            margin: 0;
            padding: 0;
            color: #ffffff;
        }

        .sobreNosotros {
            background: url("../public/imagenes/form.png") no-repeat center center fixed;
            width: 100%;
            height: 100vh;
            padding: 50px;
            font-size: 1.7rem;
            box-sizing: border-box;
        }

        .contenido {
            background-color: #4e3b31af;
            padding: 20px;
            border-radius: 10px;
            font-family: "Jersey 10", sans-serif;
            font-weight: 200;
            font-style: normal;
            text-shadow: 1px 1px #000;
        }

        h1,
        h2 {
            margin-bottom: 10px;
            margin-top: 10px;
            color: #4caf50
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
        }

        a {
            color: #0066cc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .volver {
            width: 300px;
            font-size: 3rem;
            color: #fff;
            text-transform: uppercase;
            padding: 10px 20px;
            border-radius: 10px;
            border: 2px solid #4caf50;
            background: #4E3B31f0;
            box-shadow: 3px 3px #4caf50;
            cursor: pointer;
            margin: 20px 0;
            margin-right: 75px;
            position: fixed;
            left: 16px;
            bottom: 16px;
            font-family: "Jersey 10", sans-serif;
            font-weight: 200;
            font-style: normal;
            text-shadow: 1px 1px #000;
        }

        .volver:active {
            box-shadow: none;
            transform: translate(3px, 3px);
        }

        .volver:hover {
            color: #4caf50;
            transition: 0.2s linear;
        }
    </style>
</head>

<body>
    <div class="sobreNosotros">
        <div class="contenido">
            <h1>Sobre Nosotros</h1>
            <p>Somos un equipo de desarrolladores apasionados por la creación de videojuegos interactivos y emocionantes. Nuestro objetivo es ofrecer experiencias únicas que combinen diversión y aprendizaje.</p>

            <h2>Equipo de Desarrollo</h2>
            <ul>
                <li><strong>Yassin LAHHIT</strong></li>
                <li><strong>ALEX HERNANI PEREZ</strong></li>
            </ul>

            <h2>Nuestra Misión</h2>
            <p>Nuestra misión es crear juegos que no solo entretengan, sino que también inspiren a los jugadores a aprender y crecer. Creemos en el poder de los videojuegos como herramientas educativas y de desarrollo personal.</p>

            <h2>Contacto</h2>
            <p>Si deseas ponerte en contacto con nosotros, puedes enviarnos un correo electrónico a yassin: <a href="mailto:yassin.lahhit@outlook.com">
                    yassin.lahhit@outlook.com</a></p>

            <p>Si deseas ponerte en contacto con nosotros, puedes enviarnos un correo electrónico a alex: <a href="mailto:hernanialex55@gmail.com">
                    hernanialex55@gmail.com</a></p>

            <p><i class="fab fa-github"></i> Para Descargar el juego: <a href="https://github.com/yassinlahhit95/juego.git" target="_blank"> Github Repositorio</a></p>
        </div>
        <button class="volver" onclick="window.location.href='../index.html'"><- Volver</button>
    </div>

</body>

</html>