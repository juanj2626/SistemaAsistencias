<?php
include("../config/conexion.php");

// traer asignaturas para el select
$res_asig = $conn->query("SELECT * FROM asignatura");

// guardar grupo
if(isset($_POST['nombre'])){
    //registra la entrada
    $nombre = $_POST['nombre'];
    $asignatura_id = $_POST['asignatura_id'];

    //hace una consulta en la base de datos
    $sql = "INSERT INTO grupo (nombre, asignatura_id) 
            VALUES ('$nombre','$asignatura_id')";
    //ejecuta
    $conn->query($sql);
    
    echo "Grupo guardado <br><br>";
}
?>

<h2>Crear Grupo</h2>

<form method="POST">

    Nombre:<br>
    <input type="text" name="nombre"><br><br>

    Asignatura:<br>
    <select name="asignatura_id">

        <?php
        while($asig = $res_asig->fetch_assoc()){
            echo "<option value='".$asig['id']."'>".$asig['nombre']."</option>";
        }
        ?>

    </select><br><br>

    <button>Guardar</button>

</form>