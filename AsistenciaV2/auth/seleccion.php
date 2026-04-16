 <?php
    // Procesar el formulario
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        
        if($tipo === 'alumno') {
            header('Location: ../seccionesAlum/inicio.php?email=' . urlencode($email));
            exit;
        } else if($tipo === 'docente') {
            header('Location: ../seccionesDoc/inicio.php?email=' . urlencode($email));
            exit;
        }
    }
?>