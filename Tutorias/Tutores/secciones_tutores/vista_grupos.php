<?php include('../templates_tutores/cabecera.php'); ?>
<?php include('../secciones_tutores/grupos.php'); ?>
<br>
<div class="row">
    <div class="col-12">
        <a class="title">Mis grupos</a><br>
        <table class="table">
            <thead class="thead">
                <tr>
                    <th class="col-3">Clase</th>
                    <th class="col-5">Alumnos inscritos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($CursosTutor as $curso):?>
                    <?php if($CursosTutor != ""): ?>
                <tr>
                    <td class="tdd"><?php 
                    echo $curso["nombre_curso"];  ?>
                    </td>
                    <td class="tdd"><?php if (count($curso['alumno']) > 0): ?>
                        <?php foreach($curso["alumno"] as $alumnos){ ?>
                        -    <?php echo $alumnos["nombre"]," ",$alumnos["apellidos"]; ?><br>
                            <?php } ?>
                            <?php else: ?>
                            <p>No hay alumnos inscritos.</p>
                        <?php endif; ?>
                            
                    </td>
                    <td class="tdd">
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?php echo $curso['id'];?>">
                            <a href="../Actividades/ver_entregas.php?id=<?= $curso['id']; ?>"
                            type="submit" value="Abrir" 
                            name="accion" class="btn btn-primary">Abrir curso</a>
                        </form>
                    </td>
                </tr>
                <?php else: ?>
                    <p>No ha creado ningun curso, vaya a la pestaña de Crear Cursos para iniciar.</p>
                <?php endif; ?>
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

<?php include('../templates_tutores/pie.php'); ?>

