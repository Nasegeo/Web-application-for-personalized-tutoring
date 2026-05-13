<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$correo=isset($_POST['usuario'])?$_POST['usuario']:'';
$password=isset($_POST['password'])?$_POST['password']:'';

if($_POST){
    $mensaje="Usuario o cotraseña incorrectos";
    if($_POST["usuario"] == "admin" && $_POST["password"]=='admin'){
        $_SESSION['usuario'] = $_POST["usuario"];
        header('Location: secciones/index.php');
    }

    $sql = "SELECT * FROM alumno WHERE correo = :usuario";
    $consulta = $conexionBD->prepare($sql);
    $consulta->bindParam(":usuario", $correo);
    $consulta->execute();
    $alumno = $consulta->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT * FROM tutor WHERE correo = :usuario";
    $consulta = $conexionBD->prepare($sql);
    $consulta->bindParam(":usuario", $correo);
    $consulta->execute();
    $tutor = $consulta->fetch(PDO::FETCH_ASSOC);

    if($alumno == true){
        if (password_verify($password, $alumno['contrasena'])) {
        $_SESSION['alumno'] = $_POST['usuario'];
        header("Location:../Alumnos/secciones_alumnos/index.php");
        exit;
    } else {
        echo "Contraseña incorrecta.";
    }}
    if($tutor == true){
        if (password_verify($password, $tutor['contrasena'])) {
        $_SESSION['tutor'] = $_POST['usuario'];
        header("Location:../Tutores/secciones_tutores/index.php");
        exit;
    } else {
        echo "Contraseña incorrecta";
    }}

}
?>