<?php

// Crear conexión con la BD
require('../config/conexion2.php');

// Query SQL a la BD
$query = "SELECT * FROM usuario";

// Ejecutar la consulta
$resultadoUsuario = mysqli_query($conn2, $query) or die(mysqli_error($conn2));

mysqli_close($conn2);