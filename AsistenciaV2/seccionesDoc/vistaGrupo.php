<?php include('../templates/cabecera.php'); ?>
<?php include('../modelos/Grupo.php'); ?>

<!-- tabla de formulario Crud -->
<div class = "col -md-5">
    <form action="" method="POST">

        <div class="card">
            <div class="card-header">Grupo</div>
            <div class="card-body">
                <!-- ID -->
                <div class="mb-3">
                    <label for="" class="form-label">ID</label>
                    <input
                        type="text"
                        class="form-control"
                        name="id"
                        value="<?php echo $id; ?>"
                        placeholder="Id del grupo"
                        
                    />
                </div>
                <!-- Nombre del grupo -->
                <div class="mb-3">
                    <label for="" class="form-label">Grupo</label>
                    <input
                        type="text"
                        class="form-control"
                        name="grupo"
                        value="<?php echo $grupo; ?>"
                        placeholder="Nombre del grupo"
                    />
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
                    <th scope="col">Grupo</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($listaGrupos as $Grupo){ ?>
                    <tr >
                        <td ><?php echo $Grupo['id']; ?></td>
                        <td><?php echo $Grupo['nombre']; ?></td>
                        <td> 
                            <form action="" method="POST">
                                <input type="hidden" name="id" value="<?php echo $Grupo['id']; ?>">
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