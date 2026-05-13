<?php 
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD = BD::crearIstancia();

$idcurso = $_GET['id'];

$sql= 'SELECT * FROM curso WHERE id=:id';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":id", $idcurso);
$consulta->execute();
$InfoCurso=$consulta->fetchALL(PDO::FETCH_ASSOC);

$usuario = $_SESSION['alumno'];

$sql= 'SELECT * FROM alumno WHERE correo=:correo';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":correo", $usuario);
$consulta->execute();
$InfoUsuario=$consulta->fetchALL(PDO::FETCH_ASSOC);

foreach($InfoUsuario as $alumno){
    print_r($InfoUsuario);
    $idalumno = $alumno["id"];
}

$sql = "SELECT * FROM alumnos_curso WHERE idcurso = :idcurso AND idalumno = :idusuario";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':idusuario', $idalumno);
$consulta->bindParam(':idcurso', $idcurso);
$acceso = $consulta->execute();

if ($consulta->rowCount() == 0) {
    die("No tienes acceso a este curso.");
}
?>