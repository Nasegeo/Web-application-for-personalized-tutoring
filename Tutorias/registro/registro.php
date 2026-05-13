<?php 

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();


$nombre=isset($_POST['usuario'])?$_POST['usuario']:'';
$correo=isset($_POST['correo'])?$_POST['correo']:'';
$cotrasena=isset($_POST['password'])?password_hash($_POST['password'], PASSWORD_DEFAULT):'';
$confirm=isset($_POST['confirm'])?$_POST['confirm']:'';
$rol=isset($_POST['rol'])?$_POST['rol']:'';
$apellidos= '';



$accion=isset($_POST['accion'])?$_POST['accion']:'';
if($accion!=""){
    switch($accion){
        case "Registrarse":
            
if ($nombre != "" && $correo != "" && $cotrasena != "" && $confirm != "" && $rol != "") {

    $sql = "SELECT correo FROM alumno WHERE correo = :correo";
    $consulta = $conexionBD->prepare($sql);
    $consulta->bindParam(":correo", $correo);
    $consulta->execute();
    $alumno = $consulta->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT correo FROM tutor WHERE correo = :correo";
    $consulta = $conexionBD->prepare($sql);
    $consulta->bindParam(":correo", $correo);
    $consulta->execute();
    $tutor = $consulta->fetch(PDO::FETCH_ASSOC);

    if($alumno != true && $tutor != true){
        echo "Usuario registrado";
if($alumno != true & $tutor != true){
    if($rol=='tutor'){
        
        $sql= 'INSERT INTO tutor (id, nombre, apellidos, correo, contrasena) VALUES (NULL,:nombre,:apellidos,:correo,:contrasena)';
        $consulta= $conexionBD->prepare($sql);
        $consulta->bindParam(':nombre', $nombre);
        $consulta->bindParam(':apellidos', $apellidos);
        $consulta->bindParam(':correo', $correo);
        $consulta->bindParam(':contrasena', $cotrasena);
        $consulta->execute();
        header('Location: login.php');
    } 
    elseif($rol== 'alumno'){

        $sql= 'INSERT INTO alumno (id, nombre, apellidos, correo, contrasena) VALUES (NULL,:nombre,:apellidos,:correo,:contrasena)';
        $consulta= $conexionBD->prepare($sql);
        $consulta->bindParam(':nombre', $nombre);
        $consulta->bindParam(':apellidos', $apellidos);
        $consulta->bindParam(':correo', $correo);
        $consulta->bindParam(':contrasena', $cotrasena);
        $consulta->execute();
        header('Location: login.php');
    }
} 
    }

}
break;}
}


?>
