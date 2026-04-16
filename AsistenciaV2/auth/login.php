<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>



 <body>
    <div class="container">
        <div class="row">
            <div class="col-md-4"></div>

            <div class="col-md-4">
                <br>

                <div class="card">
                    <!-- cabecera -->
                    <div class="card-header">
                        Inicio de sesión
                    </div>

                    <!-- body -->
                    <div class="card-body">
                        

                        <!-- Formulario -->
                        <form action="seleccion.php" method="POST">

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" name="email" >
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" name="password">
                            </div>
                           
                            <!-- Selector entre alumno y docente -->
                            <div class="mb-3">
                                <label class="form-label">Tipo de usuario</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo" value="alumno" id="alumno" required>
                                    <label class="form-check-label" for="alumno">Alumno</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo" value="docente" id="docente" required>
                                    <label class="form-check-label" for="docente">Docente</label>
                                </div>
                            </div>

                            <!-- Botón para iniciar sesión -->
                            <button type="submit" class="btn btn-primary">
                                Iniciar sesión
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>