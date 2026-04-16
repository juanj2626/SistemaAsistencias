<?php 
include_once '../config/db.php'; 
$conexion = db::crearInstancia();

// Variables
$id = isset($_POST['id']) ? $_POST['id'] : '';
$Nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';
    
$id_grupo = isset($_POST['id_grupo']) ? $_POST['id_grupo'] : '';

if($accion != ''){

    switch ($accion) {

        case 'Agregar':

            $sql = "INSERT INTO estudiante (nombre, id_grupo) VALUES (:Nombre, :id_grupo)";

            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':Nombre', $Nombre);
            $consulta->bindParam(':id_grupo', $id_grupo);
            $consulta->execute();
            header('Location: ../seccionesDoc/vistaAlumno.php');

        break;

        case 'Editar':

            $sql = "UPDATE estudiante 
                    SET nombre=:Nombre, id_grupo=:id_grupo 
                    WHERE id=:id";

            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':Nombre', $Nombre);
            $consulta->bindParam(':id_grupo', $id_grupo);
            $consulta->bindParam(':id', $id);
            $consulta->execute();

            header('Location: ../seccionesDoc/vistaAlumno.php');

        break;

        case 'Eliminar':

            $sql = "DELETE FROM estudiante 
                    WHERE id=:id";

            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':id', $id);
            $consulta->execute();

            header('Location: ../seccionesDoc/vistaAlumno.php');

        break;

        case 'Seleccionar':

            $sql = "SELECT * FROM estudiante 
                    WHERE id=:id";

            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':id', $id);
            $consulta->execute();

            $Alumno = $consulta->fetch(PDO::FETCH_ASSOC);

            $id = $Alumno['id'];
            $Nombre = $Alumno['nombre'];
            $id_grupo = $Alumno['id_grupo'];

        break;
    }
}

// Mostrar lista

$consulta = $conexion->prepare("
    SELECT 
            estudiante.id AS id,
            estudiante.nombre AS nombre ,
            grupo.nombre AS id_grupo
    FROM Estudiante
    INNER JOIN grupo 
        ON estudiante.id_grupo = grupo.id
");

$consulta->execute();
$listaAlumno = $consulta->fetchAll();

// consulta para grupos
$consultaGrupos= $conexion->prepare("SELECT id, nombre FROM grupo");
$consultaGrupos->execute();
$listaGrupos = $consultaGrupos->fetchAll();




?>