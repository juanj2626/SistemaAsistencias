<?php 
include_once '../config/db.php'; 
$conexion = db::crearInstancia();

/* ===========================
   CONSULTA REAL CORRECTA
=========================== */

$consulta = $conexion->prepare("
    SELECT 
        a.id,
        e.nombre AS nombre,
        g.nombre AS grupo,
        ag.nombre AS asignatura,
        a.fecha,
        a.estado

    FROM asistencia a

    INNER JOIN estudiante e 
        ON a.id_estudiante = e.id

    INNER JOIN asignatura ag 
        ON a.id_asignatura = ag.id

    INNER JOIN grupo g 
        ON ag.id_grupo = g.id

    ORDER BY a.fecha DESC
");

$consulta->execute();
$listaAlumno = $consulta->fetchAll();


?>