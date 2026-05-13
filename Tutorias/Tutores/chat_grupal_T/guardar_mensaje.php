<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD = BD::crearIstancia();

$idcurso = $_POST['idcurso'];
$idusuario = $_POST['idusuario'];
$nombre = $_POST['nombre_usuario'];
$apellidos = $_POST['apellidos'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO mensajes_grupo (idusuario, nombre_usuario, apellidos, idcurso, mensaje) 
        VALUES (:idusuario, :nombre_usuario, :apellidos, :idcurso, :mensaje)";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':idusuario', $idusuario);
$consulta->bindParam(':nombre_usuario', $nombre);
$consulta->bindParam(':apellidos', $apellidos);
$consulta->bindParam(':idcurso', $idcurso);
$consulta->bindParam(':mensaje', $mensaje);
$consulta->execute();

