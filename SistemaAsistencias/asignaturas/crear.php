<?php
include("../config/conexion.php");

$res_asig = $conn->query("SELECT * FROM asignatura");   

//capturamos el dato del usuario
if (isset($_POST['nombre'])){

    $nombre = $_POST['nombre'];

    //le hace la consulta a la base de datos
    $sql = "INSERT INTO asignatura (nombre, docente_id) 
            VALUES ('$nombre',1)";

    //ejecuta la consulta
    $conn->query($sql);

    echo "Asignatura guardada";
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