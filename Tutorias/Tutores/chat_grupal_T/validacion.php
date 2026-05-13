<?php 
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD = BD::crearIstancia();

$idcurso = $_SESSION['idcurso'];

$sql= 'SELECT * FROM curso WHERE id=:id';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":id", $idcurso);
$consulta->execute();
$InfoCurso=$consulta->fetchALL(PDO::FETCH_ASSOC);

$usuario = $_SESSION['tutor'];

$sql= 'SELECT * FROM tutor WHERE correo=:correo';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":correo", $usuario);
$consulta->execute();
$InfoUsuario=$consulta->fetchALL(PDO::FETCH_ASSOC);

foreach($InfoUsuario as $tutor){
    $idtutor = $tutor["id"];
}

$sql = "SELECT * FROM curso WHERE id = :idcurso AND idtutor = :idusuario";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':idusuario', $idtutor);
$consulta->bindParam(':idcurso', $idcurso);
$acceso = $consulta->execute();

if ($consulta->rowCount() == 0) {
    die("No tienes acceso a este curso.");
}

$accion=isset($_POST['accion'])?$_POST['accion']:'';

if($accion!= ''){
    switch ($accion){
        case 'Regresar':
        print_r($accion);
        //header("Location: ../Actividades/ver_entregas.php?id=$idcurso");
        exit();
    }
}
?>