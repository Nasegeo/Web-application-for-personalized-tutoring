<?php 

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

//Consulta usuario
$usuario=$_SESSION['tutor'];

$sql= 'SELECT * FROM tutor WHERE correo=:correo';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":correo", $usuario);
$consulta->execute();
$InfoUsuario=$consulta->fetchALL(PDO::FETCH_ASSOC);

foreach($InfoUsuario as $user):

// Muestra los cursos creados por el tutor
$sql= 'SELECT * FROM curso WHERE idtutor=:id';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":id", $user["id"]);
$consulta->execute();
$CursosTutor=$consulta->fetchALL(PDO::FETCH_ASSOC);

// Muestra los alumnos inscritos en los cursos creados por el tutor
foreach($CursosTutor as $clave => $curso){
    $sql= 'SELECT * FROM alumno WHERE id IN (SELECT idalumno FROM alumnos_curso WHERE idcurso = :idcurso)';
    $consulta=$conexionBD->prepare($sql);
    $consulta->bindParam(":idcurso",$curso["id"]);
    $consulta->execute();
    $CursoAlumnos=$consulta->fetchAll();
    $CursosTutor[$clave]["alumno"]=$CursoAlumnos;
}
endforeach;
?>