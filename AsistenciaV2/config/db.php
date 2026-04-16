<?php
class db{
    //propiedad para almacenar la instancia de la conexión a la base de datos
    public static $instancia = null;
    
    //método para crear la instancia de la conexión a la base de datos
    public static function crearInstancia(){
        // si la instancia no existe se crea una nueva conexión a la base de datos
        if ( !isset(self::$instancia) ) {

             //manejo de errores
             $opciones[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;

             //conexión a la base de datos
             self::$instancia = new PDO('mysql:host=localhost;dbname=sistemaasistencias', 'root', '', $opciones);
             echo "conexión exitosa";

        }
        return self::$instancia;
    }    
}
?>



<
