<?php
session_start();

if (!isset($_SESSION["tutor"])){
    header("Location:../../login.php");
}

?>
<!doctype html>
<html lang="en">
    <head>
        <title>Crear actividades</title>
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
    </head>
    <body>
    <div class="container"><br><br>
        <div class="col-9">
            <table class="table">
                <thead>
                <tr>
                    <th class="col-1">ID</th>
                    <th class="col-5">Actividades</th>
                    <th class="col-3">Estado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Actividad de bievenida al curso</td>
                    <td>Pendiente</td>
                </tr>
            </tbody>
            </table>

        </div>
    </div>
    </body>
</html>