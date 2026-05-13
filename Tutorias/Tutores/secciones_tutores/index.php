<?php include('../templates_tutores/cabecera.php'); ?>
<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

$usuario=$_SESSION['tutor'];

$sql= 'SELECT * FROM tutor WHERE correo=:correo';
$consulta=$conexionBD->prepare($sql);
$consulta->bindParam(":correo", $usuario);
$consulta->execute();
$InfoUsuario=$consulta->fetchALL(PDO::FETCH_ASSOC);
foreach($InfoUsuario as $user){
    $_SESSION["nombre"] = $user["nombre"];
    $_SESSION["apellidos"] = $user["apellidos"];
}
?>

<div class="p-5 bg-light">
    <div class="container-index">
        <h1 class="usuario"> Tutor <?php echo $_SESSION["nombre"], " ", $_SESSION["apellidos"]; ?> </h1>
        <h1 class="display-3">¡Bienvenid@ de vuelta!</h1>
        <p class="lead">¡Gracias por su aportación a la educación de nuestro futuro!</p>
        <hr class="my-2">
        <p class="lead">
            <a class="btn btn-primary btn-lg" href="vista_grupos.php" role="button">Iniciar</a>
        </p>
    </div>
</div>


<?php include('../templates_tutores/pie.php'); ?>