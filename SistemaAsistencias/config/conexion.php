
<?php
    /**
    *conecta y detecta algun error
    */
    //este bloque conecta la base de datos
    $host="localhost";
    $user="root";
    $password="";
    $db="asistencia_qr_v2";
    //variable que guarda la conexion
    $conn = new mysqli($host, $user ,$password ,$db);

    // verifica si hubo error en la conexión
    if($conn ->connect_error){
        //si hubo error detiene el programa, y muestra que ocurrio
        die("ERROR DE CONEXION" .$conn->connect_error);
    }

    ?>