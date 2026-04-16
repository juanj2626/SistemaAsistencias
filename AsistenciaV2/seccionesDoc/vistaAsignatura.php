<?php include('../templates/cabecera.php'); ?>
<?php include('../modelos/Asignatura.php'); ?>


<!-- tabla de formulario Crud -->
<div class = "col -md-5">
    <form action="" method="POST">

        <div class="card">
            <div class="card-header">Asignatura</div>
            <div class="card-body">
                <!-- ID -->
                <div class="mb-3">
                    <label for="" class="form-label">ID</label>
                    <input
                        type="text"
                        class="form-control"
                        name="id"
                        value="<?php echo $id; ?>"
                        placeholder="Id de la asignatura"
                        
                    />
                </div>
                <!-- Nombre de la asignatura -->
                <div class="mb-3">
                    <label for="" class="form-label">Asignatura</label>
                    <input
                        type="text"
                        class="form-control"
                        name="asignatura"
                        value="<?php echo $NombreAsignatura; ?>"
                        placeholder="Nombre de la asignatura"
                    />
                </div>
                <!-- Grupo -->
                <div class="mb-3">
                    <label for="" class="form-label">Grupo</label>
                    <select
                        class="form-control"
                        name="id_grupo"
                    >
                        <option selected>Select un grupo</option>
                        <?php foreach($listaGrupos as $Grupo){ ?>
                        <option 
                             value="<?php echo $Grupo['id']; ?>"
                        >
                            <?php echo $Grupo['nombre']; ?>
                        </option>
                        <?php } ?>  
                    </select>
                </div>
                <!-- Botones -->
                <div class="btn-group" role="group" aria-label="Button group name">
                    <button
                        type="submit"   
                        name="accion" 
                        value="Agregar"
                        class="btn btn-primary"
                    >
                        Agregar
                    </button>
                    <button
                        type="submit"   
                        name="accion" 
                        value="Editar"
                        class="btn btn-primary"
                    >
                        Editar
                    </button>
                    <button
                        type="submit"  
                        name="accion" 
                        value="Eliminar"
                        class="btn btn-primary"
                    >
                        Eliminar
                    </button>
                </div>
                
            </div>
        </div>
    </form>
</div>

<div class = "col -md-7">

    <div
        class="table-responsive"
    >
        <table
            class="table table-primary"
        >
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Asignatura</th>
                    <th scope="col">Grupo</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($listaAsignatura as $Asignatura){ ?>
                    <tr >
                        <td ><?php echo $Asignatura['id']; ?></td>
                        <td><?php echo $Asignatura['asignatura']; ?></td>
                        <td><?php echo $Asignatura['grupo']; ?></td>
                        <td> 
                            <form action="" method="POST">
                                <input type="hidden" name="id" value="<?php echo $Asignatura['id']; ?>">
                                <input type="submit"  value="Seleccionar" name="accion" class="btn btn-info">
                            </form>
                        </td>
                    </tr>
               <?php } ?>
            </tbody>
        </table>
    </div>
    

</div>
<?php include('../templates/pie.php'); ?>