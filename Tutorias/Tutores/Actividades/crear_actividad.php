<?php
session_start();

$idcurso = $_SESSION['idcurso'];

if (!isset($_SESSION["tutor"])){
    header("Location:../../index.php");
}

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$sql= 'SELECT nombre_curso FROM curso WHERE id=:idcurso';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":idcurso", $idcurso);
$consulta->execute();
$curso=$consulta->fetchALL(PDO::FETCH_ASSOC);

$sql= 'SELECT * FROM actividades WHERE idcurso=:idcurso';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":idcurso", $idcurso);
$consulta->execute();
$Act_curso=$consulta->fetchALL(PDO::FETCH_ASSOC);

$accion=isset($_POST['accion'])?$_POST['accion']:'';

if ($accion!="") {
    switch($accion){
        case 'Crear':
    $archivoNombre = $_FILES["archivo"]["name"];
    $archivoTmp = $_FILES["archivo"]["tmp_name"];
    $carpetaDestino = "files/";
    $rutaFinal = $carpetaDestino . uniqid() . "_" . $archivoNombre;
    move_uploaded_file($archivoTmp, $rutaFinal);

    $titulo = isset($_POST['titulo'])?$_POST['titulo']:'';
    $descripcion = isset($_POST['descripcion'])?$_POST['descripcion']:'';
    $fecha_limite = isset($_POST['fecha_limite'])?$_POST['fecha_limite']:'';

    $sql = "INSERT INTO actividades (idcurso, titulo, descripcion, fecha_limite, archivo) 
            VALUES (:idcurso, :titulo, :descripcion, :fecha_limite, :archivo)";
    $consulta = $conexionBD->prepare($sql);
    $consulta->bindParam(':idcurso', $idcurso);
    $consulta->bindParam(':titulo', $titulo);
    $consulta->bindParam(':descripcion', $descripcion);
    $consulta->bindParam(':fecha_limite', $fecha_limite);
    $consulta->bindParam(':archivo', $rutaFinal);
    $consulta->execute();

        $idcurso = $_SESSION['idcurso'];
        header("Location: ver_entregas.php?id=$idcurso");
        break;
        
        case "Borrar":
            $idactividad=isset($_POST['id'])?$_POST['id']:'';
            $sql="DELETE FROM actividades WHERE id=:idactividad";
            $consulta=$conexionBD->prepare($sql);
            $consulta->bindParam(":idactividad",$idactividad);
            $consulta->execute();
            header("Location: crear_actividad.php?id=$idcurso");
        break;
    }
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
                font-size: 17px;
                color: #FFFFFF;
                text-align: center;
            }
            .card-body{
                padding-bottom: 10px;
                padding-top: 10px;
            }
            .inp {
                width: 335px;
                border: 2px solid #11809cff;
                border-radius: 4px;
            }
            .fecha {
                padding-left: 2px;
                width: 165px;
                border: 2px solid #11809cff;
                border-radius: 4px;
            }
            .archivo {
                border-left: 2px solid #11809cff;
                border-radius: 4px;
            }
            .col-md-7 {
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
            a {
                text-decoration: none;
            }
            .bot {
                margin-top: 10px;
            }
            .btn1 {
                border: 2px solid #FFFFFF;
                text-decoration: none;
                color: #FFFFFF;
                padding: 6px;
                padding-top: 7px;
                padding-bottom: 7px;
                border-radius: 4px;
                margin-left: 2px;
            }
            .btn2 {
                background-color: transparent;
                border: 2px solid #11809cff;
                text-decoration: none;
                color: #11809cff;
                padding: 10px;
                padding-top: 4px;
                padding-bottom: 4px;
                border-radius: 4px;
                font-size: 15px;
                font-weight: bold;
                margin-bottom: 10px;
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
        <div class="col-12-">
            <?php foreach($curso as $nombre){?>
            <a class="a">Crear nueva actividad para el <?php echo $nombre["nombre_curso"];?></a>
            <?php }?>
            <div class="row">
            <div class="col-md-5">
                <div class="card">
                <div class="card-header">Crear actividad para curso</div>
                <div class="card-body">
            <form action="crear_actividad.php" method="post" enctype="multipart/form-data" id="actividades">
            <input type="hidden" name="idcurso" value="<?= $idcurso ?>"><br>
            <input class="inp" type="text" name="titulo" placeholder="Título" required><br><br>
            <textarea class="inp" name="descripcion" placeholder="Descripción"></textarea><br><br>
            <input class="fecha" type="date" name="fecha_limite" required><br><br>
            <input class="archivo" type="file" name="archivo"><br><br>
            <input class="btn2" value="Crear" type="submit" name="accion">
        </form>
            </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <table class="table">
        <thead class="thead">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Actividad</th>
                <th scope="col">Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($Act_curso as $actividad){ ?>
            <tr>
                <td class="tdd"> <?php echo $actividad["id"];?></td>
                <td class="tdd"> <?php echo $actividad["titulo"];?></td>
                <td class="tdd"> 
                <form action="" method="post">
                    <input type="hidden" name="id" id="id" value="<?php echo $actividad["id"] ?>"/>
                    <input type="submit"  value="Borrar" name="accion" class="btn btn-info">
                </form>
                </td>
            </tr>
            <?php } ?>
        </tbody>
            </table>
        </div>
        </div>
        </div>
        <div class="bot">
            <a href="../Actividades/ver_entregas.php?id=<?= $idcurso ?>" class="btn1">Regresar</a>
            

        </div>
    </div>
    </body>
</html>

