<?php include('../templates/cabecera.php'); ?>
<?php include('../modelos/Alumno.php'); ?>

<!-- tabla de formulario Crud -->
<div class = "col-md-5">
    <form action="" method="POST">

        <div class="card">
            <div class="card-header">Alumno</div>
            <div class="card-body">

                <!-- ID -->
                <div class="mb-3">
                    <label for="" class="form-label">ID</label>
                    <input
                        type="text"
                        class="form-control"
                        name="id"
                        id="id"
                        value="<?php echo $id; ?>"
                        aria-describedby="helpId"
                        placeholder="Id del alumno"
                    />
                </div>

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="" class="form-label">Nombre</label>
                    <input
                        type="text"
                        class="form-control"
                        name="nombre"
                        id="nombre"
                        value="<?php echo $Nombre; ?>"
                        aria-describedby="helpId"
                        placeholder="Nombre del alumno"
                    />
                </div>

                <select
                    class="form-control"
                    name="id_grupo"
                    required
                >

                    <option value="">Seleccione un grupo</option>

                    <?php foreach($listaGrupos as $Grupo){ ?>
                        <option 
                            value="<?php echo $Grupo['id']; ?>"
                        >
                            <?php echo $Grupo['nombre']; ?>
                        </option>
                    <?php } ?>  

                </select>
<br>
                <!-- Botones -->
                <div class="btn-group" role="group">

                    <button
                        type="submit"
                        name="accion"
                        value="Agregar"
                        class="btn btn-success"
                    >
                        Agregar
                    </button>

                    <button
                        type="submit"
                        name="accion"
                        value="Editar"
                        class="btn btn-warning"
                    >
                        Editar
                    </button>

                    <button
                        type="submit"
                        name="accion"
                        value="Eliminar"
                        class="btn btn-danger"
                    >
                        Eliminar
                    </button>

                </div>

            </div>
        </div>

    </form>
</div>

<div class = "col-md-7">

    <div
        class="table-responsive"
    >
        <table
            class="table table-primary"
        >
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Grupo</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($listaAlumno as $Alumno){ ?>

                    <tr>

                        <td>
                            <?php echo $Alumno['id']; ?>
                        </td>

                        <td>
                            <?php echo $Alumno['nombre']; ?>
                        </td>

                        <td>
                            <?php echo $Alumno['id_grupo']; ?>
                        </td>

                        <td> 
                            <form action="" method="POST">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?php echo $Alumno['id']; ?>"
                                >

                                <input
                                    type="submit"
                                    value="Seleccionar"
                                    name="accion"
                                    class="btn btn-info"
                                >

                            </form>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>
    </div>

</div>

<?php include('../templates/pie.php'); ?>