<?php include("registro.php");?>
<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"content="width=device-width, initial-scale=1, shrink-to-fit=no"/>

        <!-- Bootstrap CSS v5.2.1 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous"/>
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
                color: var(--color-blanco);
                font-family: Arial, sans-serif;
            }

            .card {
                background-color: var(--color-blanco);
                border: 1px solid var(--color-azul-principal);
                border-radius: 10px;
                box-shadow: 0 0 15px rgba(0, 115, 255, 0.3);
            }

            .card-header {
                background-color: var(--color-azul-principal);
                color: var(--color-blanco);
                font-weight: bold;
                text-align: center;
            }

            .form-label {
                color: var(--color-negro);
            }

            .form-control {
                background-color: transparent;
                color: var(--color-azul-oscuro);
                border: 2px solid var(--color-azul-oscuro);
                border-radius: 4px;
            }

            .form-control:focus {
                border-color: var(--color-azul-principal);
                box-shadow: 0 0 5px var(--color-azul-principal);
            }

            .btn-primary {
                background-color: transparent;
                border: 2px solid var(--color-azul-principal);
                color: var(--color-azul-principal);
                font-weight: bold;
            }

            .btn-primary:hover {
                background-color: #7ab6ffff;
            }

            a {
                color: #b971f0ff
                text-decoration: none;
            }

            a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
    <div class="container">
        <div class="row">
        <div class="col-md-4">
                    
        </div>
        <div class="col-md-4">
        <br>
        <br>
        <form id="registro" action="" method="post">
            <div class="card">
            <div class="card-header">Registro</div>
                <div name="acctions" class="card-body">
                    <div class="mb-3">
                        <label for="" class="form-label">Nombre</label>
                        <input type="text"
                            class="form-control"
                            name="usuario"
                            id="usuario"
                            aria-describedby="helpId"
                            placeholder="Escriba su primer nombre"/>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Correo</label>
                        <input type="text"
                            class="form-control"
                            name="correo"
                            id="correo"
                            aria-describedby="helpId"
                            placeholder="Escriba su correo electronico"/>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Contraseña</label>
                        <input type="password"
                            class="form-control"
                            name="password"
                            id="password"
                            aria-describedby="helpId"
                            placeholder="Escriba su cotraseña"/>
                            <p ></p>
                        <input type="password"
                            class="form-control"
                            name="confirm"
                            id="contraseña"
                            aria-describedby="helpId"
                            placeholder="Confirme su cotraseña"/>
                    </div>
                    <div class="mb-3">
                        <label for="rol">Seleccione cual será su función:</label>
                        <br>
                        <select id="rol" name="rol" required>
                        <option value=""></option>
                        <option value="alumno">Alumno</option>
                        <option value="tutor">Tutor</option>
                        </select>
                    </div>
                    <input value="Registrarse" name="accion" id="button" type="submit" class="btn btn-primary">
                    <p id="respuesta"></p> <p id="error" style="color: red;">
                    <p></p>
                    <div>
                        <label for="link">Ya tengo cuenta, <a class="#" href=" login.php">Iniciar sesión</a></label>
                    </div>
                </div>
        </form>
        </div>                   
        </div>
        </div>
    </div>
        <!-- Bootstrap JavaScript Libraries -->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
        
        <script>document.getElementById("registro").addEventListener("submit", function(event) {
            const usuario = document.getElementById("usuario").value;
            const correo = document.getElementById("correo").value;
            const password = document.getElementById("password").value;
            const confirm = document.getElementById("contraseña").value;
            const rol = document.getElementById("rol");
            const error = document.getElementById("error");

            if (password !== confirm) {
                event.preventDefault();
                error.textContent = "Las contraseñas no coinciden.";
                return;
            }
            if (rol == "") {
                event.preventDefault(); // Detiene el envío del formulario
                error.textContent = "Debe seleccionar una opción.";
                return;
            }
            if (!usuario || !correo || !password || !confirm || !rol) {
                event.preventDefault();
                error.textContent = "Todos los campos son obligatorios.";
                return;
            } else {
                error.textContent = "";
                
            }
        });
        </script>

    </body>
</html>


