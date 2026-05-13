<!doctype html>
<html lang="en">
    <head>
        <title>Pagina principal</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"/>
        <style> 
            :root {
                --color-azul-principal: #0b6075ff;
                --color-azul-oscuro: #191f38ff;
                --color-negro: #000000;
                --color-blanco: #FFFFFF;
                --color-gris-claro: #F2F2F2;
                --color-gris-medio: #B0B0B0;
            }
            body {
                background-color: var(--color-azul-oscuro);
                font-family: Arial, sans-serif;
            }

            .sec {
                border: 4px solid #1111;
                background-color: var(--color-azul-oscuro);
                color: var(--color-azul-principal);
                border-radius: 4px;
                display: flex;
                text-align: center;
                justify-content: center;
            }
            .navbar.navbar-expand.navbar-light.bg-light {
                border: 4px solid #9fd2dfff;
                background-color: var(--color-azul-oscuro);
                color: var(--color-azul-principal);
                border-radius: 8px;
                padding-top: 0px;
                padding-bottom: 0px;
            }
            .nav.navbar-nav {
                background-color: #9fd2dfff;
                border: 2px solid #9fd2dfff;
                border-radius: 2px;
                display: flex;
                gap: 40px;
                padding: 10px;
                font-weight: bold;
            }

            .nav-item.nav-link.active {
                border: 2px solid #0b6075ff;
                color: #0b6075ff;
                padding-top: 4px;
                padding-left: 10px;
                padding-right: 10px;
                border-radius: 4px;
                width: 146px;
            }
            .nav-item.nav-link {
                border: 2px solid #9fd2dfff;
                color: #9fd2dfff;
                padding-top: 4px;
                padding-left: 10px;
                padding-right: 10px;
                border-radius: 4px;
                width: 136px;
            }
            .container {
                border: 3px solid var(--color-blanco);
                background-color: var(--color-blanco);
                padding: 20px;
                padding-top:0px;
                padding-bottom: 0px;
                margin: 10px auto;
                margin-bottom: 20px;
                border-radius: 4px;
                text-align: center;
                color: var(--color-azul-oscuro);
            }
            .tittl {
                font-size: 37px;
            }
        </style>
    </head>
    <body>
        <br>
    <div class="sec">
    <nav class="navbar navbar-expand navbar-light bg-light">
        <div class="nav navbar-nav">
            <a href=""></a>
            <a class="nav-item nav-link" href=""></a>
            <a class="nav-item nav-link" href=""></a>
            <a class="nav-item nav-link" href=""></a>
            <a class="nav-item nav-link active" href=" registro/login.php">Iniciar sesión</a>
            <a class="nav-item nav-link active" href=" registro/vista_registro.php">Registrarse</a>
            <a href=""></a>
        </div>
    </nav>
    </div>
    <div class="container">
<div class="p-5 bg-light">
    <div class="container-index">
        <h1 class="tittl">Bienvenid@ a las Tutorías personalizadas</h1><br>
        <p class="lead">¡Todos juntos construiremos un futuro mejor!</p>
        <hr class="my-2">
        <p class="lead">"La educación es la llave que abre todas las puertas. Hoy empezamos a construir el futuro."</p>
    </div>
</div>
    </div>
    <div class="container">
        <div class="container my-5">
    <h2 class="tittl">Nuestro Objetivo</h2><br>
    <p class="text-center">
        Brindar una plataforma accesible para todo el que busque conocimiento, que cuente con maestros independientes con estudios demostrables, 
        valores alineados a los de la plataforma y que brinden una clase personalizada de acuerdo con el perfil del alumno
        y darle seguimiento al aprendizaje del alumno mientras este aun requiera sus servicios.
    </p>
    </div>
    </div>

    <div class="container">
<!-- Lo que ofrecemos -->
<div class="container my-5">
    <h2 class="tittl">¿Qué es lo que ofrecemos?</h2><br>
    <ul class="list-group list-group-flush">
        <li class="list-group-item">Tutorías personalizadas adaptadas al ritmo de cada estudiante.</li>
        <li class="list-group-item">Ambiente sano y libre de conductas inapropiadas.</li>
        <li class="list-group-item">Seguimiento continuo del progreso académico.</li>
        <li class="list-group-item">Acceso a foros y sesiones grupales de refuerzo.</li>
    </ul>
</div>
    </div>

<!-- Footer -->
<footer class="bg-primary text-white text-center p-3">
    <p>&copy; <?php echo date("Y"); ?> Plataforma de Tutorías Personalizadas. Todos los derechos reservados.</p>
</footer>
    
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>