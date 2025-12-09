<?php
 
// Crear conexión con la BD
require('../config/conexion2.php');

// Sacar la CP de la entidad
$cedulaEliminar = $_POST["codigoEliminar"];

// Query SQL a la BD
$query = "DELETE FROM usuario WHERE CODIGO = '$codigoEliminar'";

// Ejecutar consulta
$result = mysqli_query($conn2, $query) or die(mysqli_error($conn2));

if($result): 
    // Si fue exitosa, redirigirse de nuevo a la página de la entidad
    header ("Location: usuario.php");
else:
    echo "Ha ocurrido un error al eliminar este registro";
endif;
 
mysqli_close($conn2);