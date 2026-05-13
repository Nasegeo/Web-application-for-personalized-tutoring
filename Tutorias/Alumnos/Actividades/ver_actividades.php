<?php
session_start();

if (!isset($_SESSION["alumno"])){
    header("Location:../../index.php");
}

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$idcurso = $_GET['id'];
$_SESSION['idcurso'] = $idcurso;

$sql= 'SELECT nombre_curso FROM curso WHERE id=:idcurso';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":idcurso", $idcurso);
$consulta->execute();
$curso=$consulta->fetchALL(PDO::FETCH_ASSOC);

$sql= 'SELECT idactividad FROM entregas WHERE idalumno=:idalumno';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":idalumno", $_SESSION["idalumno"]);
$consulta->execute();
$realizado=$consulta->fetchALL(PDO::FETCH_ASSOC);


$sql = "SELECT * FROM actividades WHERE id NOT IN (SELECT idactividad FROM entregas WHERE idalumno=:idalumno) AND idcurso=:idcurso ORDER BY fecha_limite ASC";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':idalumno', $_SESSION["idalumno"], PDO::PARAM_INT);
$consulta->bindParam(':idcurso', $idcurso, PDO::PARAM_INT);
$consulta->execute();
$actividades = $consulta->fetchAll();

?>
<?php

$accion=isset($_POST['accion'])?$_POST['accion']:'';

if($_POST){
if($accion!= ''){
    switch ($accion){
        case 'Chat':
        print_r($idcurso);
        header("Location: ../chat_grupal_A/vista_chat.php?id=$idcurso");
        exit();
        case 'Regresar':
        print_r($accion);
        $_SESSION['idcurso'] = 0;
        header("Location: ../secciones_alumnos/vista_grupos.php");
        exit();
    }
}}
?>

<?php 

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
                border-radius: 8px;
                height: 50px;
                padding-top: 3px;
            }
            .card {
                background-color: #9fd2dfff;
                text-align: center;
                color: #000000ff;
                border: 2px solid var(--color-negro);
            }
            .card-header {
                background-color: var(--color-negro);
                font-weight: bold;
                font-size: 17px;
                color: #FFFFFF;
            }
            .card-body{
                padding-bottom: 30px;
                padding-top: 20px;
            }
            .btn.btn-primary {
                background-color: #9fd2dfff;
                border: 2px solid #0b6075ff;
                font-weight: bold;
                font-size: 14px;
                border-radius: 4px;
                width: 146px;
                color: #0b6075ff;
            }
            .col-md-9 {
                background-color: #ffffffff;
                border: 2px solid #000000ff;
                border-radius: 4px;
                padding-top: 4px;
            }
            .thead {
                border-bottom: 3px solid var(--color-azul-principal);
            }
            .tdd {
                border-bottom: 3px solid var(--color-azul-principal);
            }
            .tddf {
                border-bottom: 3px solid var(--color-azul-principal);
                size: 14px;
            }
            a {
                color: var(---color-azul-oscuro);
                border: 2px solid var(--color-azul-oscuro);
                text-decoration: none;
                padding: 3px;
                font-size: 13px;
                border-radius: 6px;
            }
        </style>
    </head>
    <body>
    <div class="container"><br><br>
        <div class="row">
            <div class="col-12">
                <?php foreach($curso as $nombre){?>
                <a class="a">Actividades del <?php echo $nombre["nombre_curso"];?></a>
                <?php }?>
                <div class="row">
<div class="col-md-3">
<form action="" method="post">
<div class="card">
    <div class="card-header">Menu de acciones</div>
    <div class="card-body">
        <div class="mb-3 d-none">
    <label for="" class="form-label">ID</label>
</div>
<div class="mb-3">
    <label for="" class="form-label">Seleccione la la accion que desea realizar.</label>
    <br>
</div>

<div aria-label="">
    <button value="Chat" name="accion"
        type="submit"
        class="btn btn-primary">Chat grupal</button><br><br><br>
    <button value="Regresar" name="accion"
        type="submit"
        class="btn btn-primary">Regresar</button>
</div>
    </div>
</div>
</form>
</div>
<div class="col-md-9">
    <table class="table">
        <thead class="thead">
            <tr>
                <th class="col-3" scope="col">Actividad</th>
                <th class="col-5" scope="col">Descripción</th>
                <th class="col-2" scope="col">Fecha limite</th>
                <th class="col-1" scope="col">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($actividades as $actividad): ?>
            <tr>
                <td class="tdd"> <?= $actividad['titulo'] ?> </td>
                <td class="tdd"> <?= $actividad['descripcion'] ?> </td>
                <td class="tddf"><?= $actividad['fecha_limite'] ?></td>
                <td class="tdd"> 
                <?php if ($actividad['archivo']): ?>
                        <a href="ver_archivo.php?id=<?= $actividad['id'] ?>" target="_blank">Ver archivo</a>
                        <?php endif; ?>
                        <br><br>
                        <a href="entregar.php?idactividad=<?= $actividad['id']?>&idcurso=<?= $idcurso ?>">Entregar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
            </div>
        </div>
    </div>
</div>
    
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


