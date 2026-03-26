<h2>Lista de Asignaturas</h2>

<?php
include("../config/conexion.php");
//consulta a la base de datos
$res = $conn->query("SELECT * FROM asignatura");
?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
</tr>

<?php
//saca los datos uno por uno
while($row = $res->fetch_assoc()){

    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['nombre']."</td>";
    echo "</tr>";
    
}
?>
</table>