<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD = BD::crearIstancia();

$idcurso = $_GET['idcurso'];

$sql = "SELECT * FROM mensajes_grupo WHERE idcurso = :idcurso ORDER BY fecha ASC";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':idcurso', $idcurso);
$consulta->execute();

$mensajes = $consulta->fetchAll(PDO::FETCH_ASSOC);

foreach ($mensajes as $msg) {
    echo "<p><strong> Usuario> " . htmlspecialchars($msg['nombre_usuario']) . " " .  $msg['apellidos'] . " :</strong> " . 
        htmlspecialchars($msg['mensaje']) . "</p>";
}
