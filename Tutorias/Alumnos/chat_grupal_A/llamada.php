<?php
session_start();
if (!isset($_SESSION['alumno'])) {
    die("Acceso no autorizado");
}

// ID del curso recibido por GET
$idcurso = isset($_GET['idcurso']) ? intval($_GET['idcurso']) : 0;

// Nombre único de la sala
$sala = "curso_grupo_" . $idcurso;

// Nombre del usuario para mostrar en Jitsi
$usuario = '';
if (isset($_SESSION['alumno'])) {
    $usuario = "Alumno: " . $_SESSION['alumno'];
} 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Llamada Grupal</title>
    <style>
        html, body {
            margin: 0; padding: 0; height: 100%;
        }
        #jitsi {
            width: 100%;
            height: 100vh;
        }
    </style>
</head>
<body>
    <div id="jitsi"></div>

    <!-- Cargar el script de Jitsi -->
    <script src="https://meet.jit.si/external_api.js"></script>
    <script>
        const domain = "meet.jit.si";
        const options = {
            roomName: "<?= $sala ?>",
            width: "100%",
            height: "100%",
            parentNode: document.querySelector('#jitsi'),
            userInfo: {
                displayName: "<?= $usuario ?>"
            }
        };
        const api = new JitsiMeetExternalAPI(domain, options);
    </script>
</body>
</html>