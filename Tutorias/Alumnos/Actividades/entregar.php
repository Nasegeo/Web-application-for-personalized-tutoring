<?php
session_start();

if (!isset($_SESSION["alumno"])){
    header("Location:../../index.php");
}

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$idactividad = $_GET['idactividad'];

$idalumno = $_SESSION['id']; // asegúrate de guardarlo al iniciar sesión

$accion=isset($_POST['Entregar'])?$_POST['Entregar']:'';

if ($accion!="") {
    switch($accion){
        case 'Entregar':
    $archivoNombre = $_FILES["archivo"]["name"];
    $archivoTmp = $_FILES["archivo"]["tmp_name"];
    $carpetaDestino = "files/";
    $rutaFinal = $carpetaDestino . uniqid() . "_" . $archivoNombre;
    move_uploaded_file($archivoTmp, $rutaFinal);

    $sql = "INSERT INTO entregas (idactividad, idalumno, archivo) 
            VALUES (:idactividad, :idalumno, :archivo)";
    $stmt = $conexionBD->prepare($sql);
    $stmt->execute([
        ':idactividad' => $idactividad,
        ':idalumno' => $idalumno,
        ':archivo' => $rutaFinal
        ]);
        $idcurso = $_SESSION['idcurso'];
        header("Location: ver_actividades.php?id=$idcurso");
        break;}
}


?>
<!doctype html>
<html lang="en">
    <head>
        <title>Actividades</title>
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
            .col-md-12 {
                display: flex;
            }
            .card {
                background-color: #9fd2dfff;
                text-align: left;
                color: #000000ff;
                border: 2px solid var(--color-negro);
                font-size: 13px;
            }
            .card-header {
                background-color: var(--color-negro);
                font-weight: bold;
                font-size: 20px;
                color: #FFFFFF;
                text-align: center;
            }
            .card-body{
                padding-bottom: 20px;
                padding-top: 20px;
                text-align: center;
            }
            .archivo {
                border-left: 2px solid #11809cff;
                border-radius: 4px;
            }
            .bot {
                margin-top: 10px;
                text-align: center;
            }
            .btn1 {
                border: 2px solid #FFFFFF;
                text-decoration: none;
                color: #FFFFFF;
                padding: 20px;
                padding-top: 7px;
                padding-bottom: 7px;
                border-radius: 4px;
                margin-left: 2px;
            }
            .btn.btn-info {
                font-weight: bold;
                border: 2px solid var(--color-azul-principal);
                background-color: transparent;
                padding: 4px;
                color: var(--color-azul-principal);
            }
        </style>
    </head>
    <body>
    <div class="container"><br><br>
        <div class="row">
        <div class="col-md-12">
            <div class="col-md-3"></div>
            <div class="col-md-6">
        <div class="card">
            <div class="card-header">Subir actividad</div>
            <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="file" name="archivo" required class="archivo"><br><br>
                <input type="submit" value="Entregar" name="Entregar" class="btn btn-info">
                </form>
            </div>
        </div>
        <div class="bot">
                    <a class="btn1" href="ver_actividades.php?id=<?= $_SESSION['idcurso']  ?>">Regresar</a>
                </div>
            </div>
        </div>
        </div>
    </div>
    </body>
</html>
