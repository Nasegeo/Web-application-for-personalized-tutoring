
<?php 

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$id=isset($_POST['id'])?$_POST['id']:'';
$nombre=isset($_POST['nombre'])?$_POST['nombre']:'';
$apellidos=isset($_POST['apellidos'])?$_POST['apellidos']:'';

$cursos=isset($_POST['cursos'])?$_POST['cursos']:'';
$accion=isset($_POST['accion'])?$_POST['accion']:'';

$usuario=$_SESSION['alumno'];

//Consulta de usuario
$sql= 'SELECT * FROM alumno WHERE correo=:correo';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":correo", $usuario);
$consulta->execute();
$InfoUsuario=$consulta->fetchALL(PDO::FETCH_ASSOC);

foreach($InfoUsuario as $user){
$_SESSION["id"]=$user["id"];
}

foreach($InfoUsuario as $clave => $user):
    $sql= "SELECT * FROM curso 
    WHERE id IN (SELECT idcurso FROM alumnos_curso WHERE idalumno=:idalumno)";

    $consulta= $conexionBD->prepare($sql);
    $consulta->bindParam(":idalumno", $user["id"]);
    $consulta->execute();
    $cursosAlumno=$consulta->fetchALL();
    $InfoUsuario[$clave]['curso']=$cursosAlumno;
    
    
foreach($InfoUsuario as $user):
    foreach($user["curso"] as $cursos){
        
    $sql= 'SELECT * FROM tutor WHERE id=:idtutor';
    $consulta=$conexionBD->prepare($sql);
    $consulta->bindParam(":idtutor", $cursos["idtutor"]);
    $consulta->execute();
    $tutoresPorId[$cursos["idtutor"]] = $consulta->fetch(PDO::FETCH_ASSOC);


    }
endforeach;
endforeach;

?>