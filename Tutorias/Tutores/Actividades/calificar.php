
<?php // Logica para ver_etregas.php
session_start();

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$idcurso=$_SESSION['idcurso'];
print_r($idcurso);
$idactividad = $_GET['idactividad'];

$sql= 'SELECT * FROM actividades WHERE id =:idactividad';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":idactividad", $idactividad);
$consulta->execute();
$actividad=$consulta->fetchALL(PDO::FETCH_ASSOC);

if (isset($_POST['calificar'])) {
    
    $observacion = isset($_POST['observaciones'])?$_POST['observaciones']:'';
    $observacion = trim($observacion);
    print_r($observacion);
    $calificacion = isset($_POST['calificacion'])?$_POST['calificacion']:0;
    print_r($calificacion);

    $sql = "UPDATE entregas 
        SET observaciones = :observaciones
        WHERE id = :idactividad";
    $stmt = $conexionBD->prepare($sql);
    $stmt->execute([
        ':idactividad' => $idactividad,
        ':observaciones' => $observacion
        ]);
    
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
    </head>
    <body>
    <div class="container"><br><br>
        <div class="row">
        <div class="col-md-4-">
        <div class="card">
            <div class="card-header">Calificar actividad del curso</div>
            <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <label for="observaciones" class="form-label">Observaciones</label><br>
                        <textarea rows="5" cols="50" maxlength="500"
                            name="observaciones"
                            id="observaciones"
                            placeholder="Escriba una retroalimentación para el alumno."></textarea>
                            <br><br>
                <label for="calificacion" class="form-label">Calificación</label>
                        <input type="number" min="0" max="10" step="0.1" 
                            name="calificacion"
                            id="calificacion"
                            placeholder="0/10"/>
                    <br><br>
                <button type="submit" name="calificar">Calificar</button>
                </form>
                <div>
                    <a href="ver_entregas.php?id=<?= $_SESSION['idcurso'] ?>">Regresar</a>
                </div>
            </div>
        </div>
        </div>
        </div>
    </div>
    </body>
</html>


