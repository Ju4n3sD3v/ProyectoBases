<?php
 
// Crear conexión con la BD
require('../config/conexion2.php');

// Sacar los datos del formulario. Cada input se identifica con su "name"
$codigo = $_POST["codigo"];
$nombre = $_POST["nombre"];
$contrasena = $_POST["contrasena"];

// Query SQL a la BD. Si tienen que hacer comprobaciones, hacerlas acá (Generar una query diferente para casos especiales)
$query = "INSERT INTO `usuario`(`CODIGO`,`NOMBRE`, `CONTRASENA`) VALUES ('$codigo', '$nombre', '$contrasena')";

// Ejecutar consulta
$result = mysqli_query($conn2, $query) or die(mysqli_error($conn2));

// Redirigir al usuario a la misma pagina
if($result):
    // Si fue exitosa, redirigirse de nuevo a la página de la entidad
	header("Location: usuario.php");
else:
	echo "Ha ocurrido un error al crear la persona";
endif;

mysqli_close($conn2);