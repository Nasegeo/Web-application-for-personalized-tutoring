<?php include('../templates_alumnos/cabecera.php'); ?>
<?php include('../secciones_alumnos/cursos.php'); ?>

<div class="row">
            <div class="col-12">
                <a class="title">Buscar cursos</a><br>
                <div class="row">
<div class="col-md-5">
<form action="" method="post">
<div class="card">
    <div class="card-header">Curso a inscribir</div>
    <div class="card-body">
        <div class="mb-3 d-none">
    <label for="" class="form-label">ID</label>
    <input
        type="text"
        class="form-control"
        name="id"
        id="id"
        value="<?php print_r($id); ?>"
        aria-describedby="helpId"
        placeholder="ID"
    />
</div>
<div class="mb-3">
    <label for="" class="form-label">Nombre del curso: </label>
    <input readonly
        type="text"
        class="form-control"
        name="nombre_curso"
        id="nombre_curso"
        value="<?php print_r($nombre_curso); ?>"
        aria-describedby="helpId"
        placeholder="Nombre del curso"
    />
</div>

<div class="btn-group" role="group" aria-label="">
    <button value="agregar" name="accion"
        type="submit"
        class="btn btn-success">Inscribirse</button>
</div>
    </div>
</div>
</form>
</div>
<div class="col-md-7">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Nombre del curso</th>
                <th scope="col">Tutor</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($listaCursos as $cursos){ ?>
            <?php $tutor = $tutoresPorId[$cursos["idtutor"]];?>
            <tr>
                <td> <?php echo $cursos['nombre_curso'] ?> </td>
                <td> <?php echo $tutor['nombre']," ",$tutor['apellidos'] ?> </td>
                <td> 
                <form action="" method="post">
                    <input type="hidden" name="id" id="id" value="<?php echo $cursos['id'] ?>"/>
                    <input type="submit" value="Seleccionar" name="accion" class="btn btn-info">
                </form>
                </td>
            </tr>
            <?php }?>
        </tbody>
    </table>
</div>
            </div>
        </div>
    </div>





<?php include('../templates_alumnos/pie.php'); ?>