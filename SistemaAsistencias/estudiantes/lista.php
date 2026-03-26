<?php

include("../config/conexion.php");
$res = $conn->query("SELECT * FROM estudiante");
?>

<h2>Lista de estudiantes</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Codigo</th>
    <th>Nombre</th>
</tr>

<?php
while($row = $res->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['codigo']."</td>";
    echo "<td>".$row['nombre']."</td>";
    echo "</tr>";
}
?>
</table>