<?php
session_start();

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD = BD::crearIstancia();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "ID de actividad no válido.";
    exit;
}

// Obtener la actividad
$sql = "SELECT archivo FROM entregas WHERE id = :id";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(':id', $id);
$consulta->execute();


$entrega = $consulta->fetch(PDO::FETCH_ASSOC);
echo $entrega['archivo'];

if (!$entrega) {
    echo "Actividad no encontrada.";
    exit;
}

$rutaArchivo = $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/Alumnos/Actividades/' . $entrega['archivo'];

// Validar que el archivo exista físicamente en el servidor
if (!file_exists($rutaArchivo)) {
    echo "Archivo no encontrado en el servidor.";
    exit;
}

// Determinar tipo MIME
$mime = mime_content_type($rutaArchivo);
header("Content-Type: $mime");
header("Content-Disposition: inline; filename=\"" . basename($rutaArchivo) . "\"");
readfile($rutaArchivo);
exit;
?>
