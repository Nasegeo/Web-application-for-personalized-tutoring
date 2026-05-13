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

$id=isset($_POST['id'])?$_POST['id']:'';
$nombre_curso=isset($_POST['nombre_curso'])?$_POST['nombre_curso']:'';
$accion=isset($_POST['accion'])?$_POST['accion']:'';
$idtutor=$user['id'];

endforeach;

if($accion!=''){

    switch ($accion){

        case 'agregar':

            $sql="INSERT INTO curso (id, nombre_curso, idtutor) VALUES (NULL,:nombre_curso,:idtutor)";
            $consulta=$conexionBD->prepare($sql);
            $consulta->bindParam(':nombre_curso',$nombre_curso);
            $consulta->bindParam(':idtutor',$idtutor);
            $consulta->execute();

        break;
        case 'editar':
            $sql="UPDATE curso SET nombre_curso=:nombre_curso WHERE id=:id";
            $consulta=$conexionBD->prepare($sql);
            $consulta->bindParam(":id",$id);
            $consulta->bindParam(":nombre_curso",$nombre_curso);
            $consulta->execute();
            echo $sql;
        break;
        case 'borrar':
            $sql="DELETE FROM curso WHERE id=:id";
            $consulta=$conexionBD->prepare($sql);
            $consulta->bindParam(":id",$id);
            $consulta->execute();
        break;
        case "Seleccionar":
            $sql= "SELECT * FROM curso WHERE id=:id";
            $consulta=$conexionBD->prepare($sql);
            $consulta->bindParam(":id",$id);
            $consulta->execute();
            $curso=$consulta->fetch(PDO::FETCH_ASSOC);
            $nombre_curso=$curso["nombre_curso"];
        break;
    }
}
?>