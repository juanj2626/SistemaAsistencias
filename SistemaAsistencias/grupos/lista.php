<?php
include("../config/conexion.php");
//cosnulta inner join para unir tablas
$sql = "SELECT grupo.id, grupo.nombre, asignatura.nombre AS asignatura
        FROM grupo
        INNER JOIN asignatura 
        ON grupo.asignatura_id = asignatura.id";
//ejecuta
$res = $conn->query($sql);
?>

<h2>Lista de Grupos</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Grupo</th>
    <th>Asignatura</th>
</tr>

<?php
while($row = $res->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['nombre']."</td>";
    echo "<td>".$row['asignatura']."</td>";
    echo "</tr>";
}
?>
</table>