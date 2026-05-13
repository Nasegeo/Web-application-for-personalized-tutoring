<?php include('../templates_alumnos/cabecera.php'); ?>
<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$usuario=$_SESSION['alumno'];

$sql= 'SELECT * FROM alumno WHERE correo=:correo';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":correo", $usuario);
$consulta->execute();
$InfoUsuario=$consulta->fetchALL(PDO::FETCH_ASSOC);
foreach($InfoUsuario as $user){
    $_SESSION["nombre"] = $user["nombre"];
    $_SESSION["apellidos"] = $user["apellidos"];
    $_SESSION["idalumno"] = $user["id"];
}


?>

<div class="p-5 bg-light">
    <div class="container-index">
        <h1 class="usuario"> Alumno <?php echo $_SESSION["nombre"], " ", $_SESSION["apellidos"]; ?></h1><br>
        <h1 class="display-3">¡Bienvenid@ de vuelta!</h1><br>
        <p class="lead">Comieza la gran aventura del conocimiento!</p>
        <hr class="my-2">
        <p class="lead">
            <a class="btn btn-primary btn-lg" href="vista_grupos.php" role="button">Iniciar</a>
        </p>
    </div>
</div>


<?php include('../templates_alumnos/pie.php'); ?>