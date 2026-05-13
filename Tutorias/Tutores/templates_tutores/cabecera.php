<?php 
session_start();

if (!isset($_SESSION["tutor"])){
    header("Location:../../index.php");
}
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
                border: 2px solid #0b6075ff;
                color: #0b6075ff;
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
                margin: 10px auto;
                border-radius: 4px;
            }
        /*------------------------Seccion de index.php---------------------*/
            .btn.btn-primary.btn-lg {
                background-color: transparent;
                font-weight: bold;
            }
            .display-3 {
                font-size: 40px;
            }
            .usuario {
                font-size: 44px;
            }
        /*------------------Seccion de vista_grupos.php---------------------*/
            .btn.btn-primary{
                background-color: transparent;
                font-weight: bold;
            }
            .thead {
                border-bottom: 3px solid var(--color-azul-principal);
            }
            .tdd {
                border-bottom: 3px solid var(--color-azul-principal);
            }
            a {
                font-weight: bold;
                text-decoration: none;
                color: var(--color-azul-oscuro);
                font-size: 30px;
                padding-top:0;
                display: flex;
                justify-content: center;
            }
        /*----------------Seccion de vista_cursos.php------------------------*/
            .card-header {
                background-color: var(--color-azul-principal);
                color: #FFFFFF;
                padding-left: 20px;
            }
            .card-body {
                border: 1px solid var(--color-azul-principal);
            }
            .form-control {
                background-color: transparent;
                color: #FFFFFF;
                border: 1px solid var(--color-azul-oscuro);
            }
            .btn-group {
                display: flex;
                gap: 50px;
            }
            .btn {
                background-color: transparent;
                border: 2px solid var(--color-azul-principal);
                color: var(--color-azul-principal);
                transition: 0.6s;
                border-radius: 5px;
                font-size: 15px;
                font-weight: bold;
            }
            .table {
                text-align: center;
            }
        /*--------------------------vista_chat.php------------------------ */
            .message {
                border: 2px solid var(--color-azul-oscuro);
                display: flex;
                justify-content: center;
                width: 1000px;
                border-radius: 4px;
                padding-top: 10px;
                padding-bottom: 0px;
                padding-left: 10px;
            }
            .mensaje {
                display: flex;         
                align-items: center;    
                gap: 5px;              
            }
            .enviar {
                border: 2px solid var(--color-azul-principal);
                background-color: var(--color-azul-principal);
                display: flex;
                justify-content: center;
                width: 80px;
                height: 50px;
                border-radius: 4px;
                color: #FFFFFF;
                padding-top: 10px;
            }
            #chat-box {
            border: 2px solid var(--color-azul-oscuro);
            height: 300px;
            overflow-y: scroll;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            }
        </style>

    </head>
    <body>
        <br>
    <div class="sec">
    <nav class="navbar navbar-expand navbar-light bg-light">
        <div class="nav navbar-nav">
            <a href=""></a>
            <a class="nav-item nav-link active" href="../secciones_tutores/index.php">Inicio </a>
            <a class="nav-item nav-link" href="../secciones_tutores/vista_grupos.php">Mis Grupos</a>
            <a class="nav-item nav-link" href="../secciones_tutores/vista_cursos.php">Crear Cursos</a>
            <a class="nav-item nav-link" href="../chat_tutores/vista_chat.php">Chat</a>
            <a class="nav-item nav-link" href="../secciones_tutores/cerrar.php">Cerrar sesión</a>
            <a href=""></a>
        </div>
    </nav>
    </div>
    <div class="container">