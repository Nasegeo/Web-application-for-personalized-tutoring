<?php include('../templates_alumnos/cabecera.php'); ?>
<?php include('../secciones_alumnos/grupos.php'); ?>
<br>
<div class="row">
    <div class="col-12">
        <a class="title">Mis cursos</a><br>
        <table class="table">
            <thead class="thead">
                <tr>
                    <th class="col-3">Clase</th>
                    <th class="col-5">Tutor</th>
                    <th class="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($InfoUsuario as $user):?>
                <?php foreach($user["curso"] as $cursos): ?>
                    <?php $tutor = $tutoresPorId[$cursos["idtutor"]];?>
                <tr>
                    <td class="tdd"><?php echo $cursos["nombre_curso"];?></td>
                    <td class="tdd">
                        <?php echo $tutor["nombre"] . " " . $tutor["apellidos"];?>
                    </td>
                    <td class="tdd">
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?php echo $cursos['id'];?>">
                            <a href="../Actividades/ver_actividades.php?id=<?= $cursos['id']; ?>"
                            type="submit" value="Abrir" 
                            name="accion" class="btn btn-primary">Abrir curso</a>
                        </form>
                    </td>
                    
                </tr>
                
                <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
    new TomSelect('#listaCursos');
</script>

<?php include('../templates_alumnos/pie.php'); ?>