<?php 
include_once '../config/db.php'; 
$conexion = db::crearInstancia();

//variables para almacenar la información del formulario
$id = isset($_POST['id']) ? $_POST['id'] : '';
$NombreAsignatura = isset($_POST['asignatura']) ? $_POST['asignatura'] : '';
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

// variables para almacenar infiormación de grupos
$id_grupo = isset($_POST['id_grupo']) ? $_POST['id_grupo'] : '';


// crud para la tabla asignatura
if($accion != ''){

    switch ($accion) {

        case 'Agregar':
            $sql = "INSERT INTO asignatura (nombre, id_grupo) 
            VALUES (:NombreAsignatura, :id_grupo)";

            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':NombreAsignatura', $NombreAsignatura);
            $consulta->bindParam(':id_grupo', $id_grupo);
            $consulta->execute();
            header('Location: ../seccionesDoc/vistaAsignatura.php');
        break;
        // cuando id sea igual a editar, se actualiza el nombre de la asignatura y el grupo al que pertenece
        case 'Editar':
            $sql = "UPDATE asignatura SET nombre=:NombreAsignatura, id_grupo=:id_grupo
             WHERE id=:id";

            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':NombreAsignatura', $NombreAsignatura);
            $consulta->bindParam(':id_grupo', $id_grupo);
            $consulta->bindParam(':id', $id);
            $consulta->execute();
            header('Location: ../seccionesDoc/vistaAsignatura.php');
        break;

        case 'Eliminar':
            $sql = "DELETE FROM asignatura WHERE id=:id";
            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':id', $id);
            $consulta->execute();
            header('Location: ../seccionesDoc/vistaAsignatura.php');
        break;
        case 'Seleccionar':
            $sql = "SELECT * FROM asignatura WHERE id=:id";
            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':id', $id);
            $consulta->execute();
            $Asignatura = $consulta->fetch(PDO::FETCH_ASSOC);
            $NombreAsignatura = $Asignatura['nombre'];
            
        break;
    }
}

$consulta = $conexion->prepare("
    SELECT 
        asignatura.id AS id,
        asignatura.nombre AS asignatura,
        grupo.nombre AS grupo
    FROM asignatura
    INNER JOIN grupo 
        ON asignatura.id_grupo = grupo.id
");
$consulta->execute();
$listaAsignatura = $consulta->fetchAll();

// consulta para grupos
$consultaGrupos= $conexion->prepare("SELECT id, nombre FROM grupo");
$consultaGrupos->execute();
$listaGrupos = $consultaGrupos->fetchAll();


?>