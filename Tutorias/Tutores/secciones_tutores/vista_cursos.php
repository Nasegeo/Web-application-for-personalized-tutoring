<?php include('../templates_tutores/cabecera.php'); ?>
<?php include('../secciones_tutores/cursos.php'); ?>

<div class="row">
    <div class="col-12">
    <a class="title">Crear cursos</a><br>
    <div class="row">
    <div class="col-md-5">
        <form action="" method="post">
            <div class="card">
                <div class="card-header">Curso seleccionado</div>
                    <div class="card-body">
                        <div class="mb-3 d-none">
                            <label for="" class="form-label">ID</label>
                                <input
                                    type="hidden"
                                    class="form-control"
                                    name="id"
                                    id="id"
                                    value="<?php echo $id; ?>"
                                    aria-describedby="helpId"
                                    placeholder="ID"/>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label"></label>
                                <input 
                                    type="text"
                                    class="form-control"
                                    name="nombre_curso"
                                    id="nombre_curso"
                                    value="<?php echo $nombre_curso; ?>"
                                    aria-describedby="helpId"
                                    placeholder="Nombre del curso"/>
                        </div>
    <div class="btn-group" role="group" aria-label="">
        <button value="agregar" name="accion"
            type="submit"
            class="btn">Agregar
        </button>
        <button value="editar" name="accion"
            type="submit"
            class="btn">Editar
        </button>
    <button value="borrar" name="accion"
        type="submit"
        class="btn"
    >
        Borrar
    </button>
</div>
    </div>
</div>
</form>
</div>
<div class="col-md-7">
    <table class="table">
        <thead class="thead">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre del curso</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($CursosTutor as $curso){ ?>
            <tr>
                <td class="tdd"> <?php echo $curso['id'] ?> </td>
                <td class="tdd"> <?php echo $curso['nombre_curso'] ?> </td>
                <td class="tdd"> 
                <form action="" method="post">
                    <input type="hidden" name="id" id="id" value="<?php echo $curso['id'] ?>"/>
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





<?php include('../templates_tutores/pie.php'); ?>