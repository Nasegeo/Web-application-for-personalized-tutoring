<?php

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$id=isset($_POST['id'])?$_POST['id']:'';
$nombre_curso=isset($_POST['nombre_curso'])?$_POST['nombre_curso']:'';
$accion=isset($_POST['accion'])?$_POST['accion']:'';

$sql= 'SELECT idcurso FROM alumnos_curso WHERE idalumno=:idalumno';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":idalumno", $_SESSION["idalumno"]);
$consulta->execute();
$TCursos= $consulta->fetch(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM curso WHERE id NOT IN (SELECT idcurso FROM alumnos_curso WHERE idalumno = :idalumno)";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':idalumno', $_SESSION["idalumno"], PDO::PARAM_INT);
$consulta->execute();
$listaCursos = $consulta->fetchAll(PDO::FETCH_ASSOC);

foreach($listaCursos as $cursos){

$sql= 'SELECT * FROM tutor WHERE id=:idtutor';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":idtutor", $cursos["idtutor"]);
$consulta->execute();
$tutoresPorId[$cursos["idtutor"]] = $consulta->fetch(PDO::FETCH_ASSOC);

}

if($accion!=''){
    switch ($accion){
        case 'agregar':
            $sql="INSERT INTO alumnos_curso (id, idalumno, idcurso) VALUES (NULL,:idalumno,:idcurso)";
            $consulta=$conexionBD->prepare($sql);
            $consulta->bindParam(':idalumno',$_SESSION["idalumno"]);
            $consulta->bindParam(':idcurso',$id);
            $consulta->execute();
            echo "<script> window.location.href='vista_grupos.php';</script>";
        break;
        case "Seleccionar":
            $sql= "SELECT * FROM curso WHERE id=:id";
            $consulta=$conexionBD->prepare($sql);
            $consulta->bindParam(":id",$id);
            $consulta->execute();
            $cursos=$consulta->fetch(PDO::FETCH_ASSOC);
            $nombre_curso=$cursos["nombre_curso"];
        break;
    }
}
?>