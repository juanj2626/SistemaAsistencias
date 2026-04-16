<?php include('../templates/cabecera.php'); ?>
<?php include('../modelos/asistencia.php'); ?>

<div class="col-md-12">

    <h1>Alumnos</h1>

    <div class="table-responsive">

        <table class="table table-striped table-hover table-borderless table-primary align-middle">

            <thead class="table-light">

                <caption>
                    Alumnos registrados en el sistema
                </caption>

                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Grupo</th>
                    <th>Asignatura</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody class="table-group-divider">

                <?php if(count($listaAlumno) > 0){ ?>

                    <?php foreach($listaAlumno as $alumno){ ?>

                        <tr>

                            <td>
                                <?php echo $alumno['id']; ?>
                            </td>

                            <td>
                                <?php echo $alumno['nombre']; ?>
                            </td>

                            <td>
                                <?php echo $alumno['grupo']; ?>
                            </td>

                            <td>
                                <?php echo $alumno['asignatura']; ?>
                            </td>

                            <td>

                                <form action="" method="POST">

                                    <input 
                                        type="hidden" 
                                        name="id" 
                                        value="<?php echo $alumno['id']; ?>"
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

                <?php } else { ?>

                    <tr>

                        <td colspan="5">
                            No hay alumnos registrados
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include('../templates/pie.php'); ?>