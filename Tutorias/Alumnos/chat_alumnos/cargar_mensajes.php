<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD = BD::crearIstancia();

$sql = "SELECT * FROM mensajes ORDER BY fecha ASC";
$consulta = $conexionBD->query($sql);
$mensajes = $consulta->fetchAll(PDO::FETCH_ASSOC);

foreach ($mensajes as $msg) {
    echo "<p><strong>" . htmlspecialchars($msg['nombre_usuario']) . ":</strong> " . htmlspecialchars($msg['mensaje']) . "</p>";
}
