<?php
include_once '../config/db.php';
$conexion = db::crearInstancia();

//variables para almacenar la información del formulario
$id = isset($_POST['id']) ? $_POST['id'] : '';
$grupo = isset($_POST['grupo']) ? $_POST['grupo'] : '';
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

//acciones para el crud
if($accion != ''){
    
    switch ($accion) {

        case 'Agregar':
            $sql = "INSERT INTO grupo (nombre) VALUES (:grupo)";
            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':grupo', $grupo);
            $consulta->execute();
            header('Location: vistaGrupo.php');
        break;

        case 'Editar':
            $sql = "UPDATE grupo SET nombre=:grupo WHERE id=:id";
            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':grupo', $grupo);
            $consulta->bindParam(':id', $id);
            $consulta->execute();
            header('Location: vistaGrupo.php');
        break;

        case 'Eliminar':
            $sql = "DELETE FROM grupo WHERE id=:id";
            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':id', $id);
            $consulta->execute();
            header('Location: vistaGrupo.php');
        break;
        case 'Seleccionar':
            $sql = "SELECT * FROM grupo WHERE id=:id";
            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':id', $id);
            $consulta->execute();
            $Grupo = $consulta->fetch(PDO::FETCH_ASSOC);
            print_r($Grupo);
            $grupo = $Grupo['nombre'];
            
        break;
    }
}


//acciones para el crud
$consulta = $conexion->prepare("SELECT * FROM grupo");
$consulta->execute();
$listaGrupos = $consulta->fetchAll();
?>