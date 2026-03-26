<?php
include("../config/conexion.php");

if(isset($_POST['usuario'])){

    $u = $_POST['usuario'];
    $p = $_POST['password'];
    $rol = $_POST['rol'];

    $sql = "SELECT * FROM usuario 
            WHERE usuario='$u' 
            AND password='$p'
            AND rol='$rol'";

    $res = $conn->query($sql);

    if($res->num_rows > 0){

        session_start();
        $_SESSION['usuario'] = $u;
        $_SESSION['rol'] = $rol;

        if($rol == 'Docente'){
            header("Location: ../dashboard/docente.php");
        }else{
            header("Location: ../dashboard/estudiante.php");
        }

    }else{
        echo "Datos incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<form method="POST">

    <label>Usuario:</label><br>
    <input type="text" name="usuario"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <label>Rol:</label><br>
    <select name="rol">
        <option value="Docente">Docente</option>
        <option value="Estudiante">Estudiante</option>
    </select><br><br>

    <button type="submit">Ingresar</button>

</form>

</body>
</html>