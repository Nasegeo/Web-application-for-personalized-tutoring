<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD = BD::crearIstancia();

$nombre = $_POST['nombre'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO mensajes (nombre_usuario, mensaje) VALUES (:nombre, :mensaje)";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':nombre', $nombre);
$consulta->bindParam(':mensaje', $mensaje);
$consulta->execute();
