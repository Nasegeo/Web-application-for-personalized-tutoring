<?php 
session_start();

if (!isset($_SESSION["tutor"])){
    header("Location:../../index.php");
}

include("validacion.php");
?>

<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />
        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"/>
        <style>
            :root {
                --color-azul-principal: #3f52ffff;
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
            .a {
                background-color: var(--color-negro);
                font-weight: bold;
                text-decoration: none;
                color: var(--color-blanco);
                font-size: 30px;
                padding-top:0;
                display: flex;
                justify-content: center;
                width: 950px;
                margin: auto;
                margin-bottom: 20px;
                margin-top: 0px;
                border-radius: 4px;
                height: 50px;
                padding-top: 3px;
            }
            #chat-box {
                background-color: #FFFFFF;
                border: 2px solid var(--color-azul-oscuro);
                height: 300px;
                overflow-y: scroll;
                padding: 10px;
                margin-bottom: 10px;
                border-radius: 4px;
            }
            .message {
                border: 2px solid var(--color-azul-principal);
                display: flex;
                justify-content: center;
                width: 1000px;
                border-radius: 4px;
                padding-top: 10px;
                padding-bottom: 0px;
                padding-left: 7px;
            }
            .mensaje {
                display: flex;          /* Activa flexbox */
                align-items: center;    /* Centra verticalmente */
                gap: 5px;              /* Espaciado entre elementos */
            }
            .enviar {
                border: 2px solid #b8f0ffff;
                background-color: transparent;
                display: flex;
                justify-content: center;
                width: 80px;
                height: 50px;
                border-radius: 4px;
                color: #b8f0ffff;
                padding-top: 10px;
            }
            .bot {
                margin-bottom: 10px;
            }
            .btn1 {
                border: 2px solid #FFFFFF;
                text-decoration: none;
                color: #FFFFFF;
                padding: 5px;
                padding-top: 6px;
                padding-bottom: 6px;
                border-radius: 4px;
                margin-left: 2px;
            }
            .btn2 {
                border: 2px solid #b8f0ffff;
                text-decoration: none;
                color: #b8f0ffff;
                padding: 5px;
                padding-top: 6px;
                padding-bottom: 6px;
                border-radius: 4px;
                margin-left: 10px;
            }
    </style>
    </head>
    <body>
        <div class="container"><br><br>
            <?php foreach($InfoCurso as $curso){?>
            <a class="a">Chat de <?php echo $curso["nombre_curso"]?></a><?php }?><br>
            <div class="bot">
                <a href="../Actividades/ver_entregas.php?id=<?= $idcurso ?>" class="btn1">Regresar</a>
                <a href="llamada.php?idcurso=<?= $idcurso ?>" class="btn2">Unirse a la llamada grupal</a>
            </div>
        <div id="chat-box"></div>
            <?php foreach($InfoUsuario as $tutor){?>
        <form id="form-chat" class="mensaje">
            <input type="hidden" name="idcurso" value="<?= $idcurso ?>">
            <input type="hidden" name="idusuario" value="<?= $tutor["id"] ?>">
            <input type="hidden" name="nombre_usuario" value="<?= $tutor["nombre"]?>">
            <input type="hidden" name="apellidos" value="<?= $tutor["apellidos"] ?>">
            <textarea name="mensaje" class="message" placeholder="Escribe tu mensaje..." required></textarea>
            <button class="enviar" type="submit">Enviar</button>
        </form>
        <?php }?>
        

    <script>
        setInterval(() => {
            fetch('cargar_mensajes.php?idcurso=<?= $idcurso ?>')
                .then(res => res.text())
                .then(data => {
                    const chat = document.getElementById('chat-box');
                    chat.innerHTML = data;
                    chat.scrollTop = chat.scrollHeight;
                });
        }, 3000);

        document.getElementById('form-chat').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('guardar_mensaje.php', {
                method: 'POST',
                body: new FormData(this)
            }).then(() => {
                this.reset();
            });
        });
    </script>
    <!-- Bootstrap JavaScript Libraries -->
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

<?php 



?>