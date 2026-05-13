<?php include('validar_login.php'); ?>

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
            /* Paleta basada en DreamHost */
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
        <form action="" method="post">
            <div class="card">
            <div class="card-header">Inicio de sesión</div>
                <div class="card-body">
                    <?php if(isset($mensaje)){ ?>
                        <div
                            class="alert alert-danger"
                            role="alert"
                        >
                            <strong><?php echo $mensaje; ?></strong>
                        </div>
                        
                        
                    <?php } ?>
                    <div class="mb-3">
                        <label for="" class="form-label">Usuario</label>
                        <input type="text"
                            class="form-control"
                            name="usuario"
                            id="usuario"
                            aria-describedby="helpId"
                            placeholder="Correo"/>
                        <small id="helpId" class="form-text text-muted">Escriba su correo electronico</small>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Contraseña</label>
                        <input type="password"
                            class="form-control"
                            name="password"
                            id="cotraseña"
                            aria-describedby="helpId"
                            placeholder="password"/>
                        <small id="helpId" class="form-text text-muted">Escriba su cotraseña</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                    <br>
                    <br>
                    <div>
                        <label for="link">No tengo cuenta, quiero <a class="#" href="vista_registro.php">Registrarme</a></label>
                    </div>
                    </div>
                </form>
            </div>
            </div>                   
        </div>
        <!-- Bootstrap JavaScript Libraries -->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    </body>
</html>