<?php
$servername = "localhost";
$username = "root";
$pass = "";
$dbname = "huellitas";

$conexion = new mysqli($servername, $username, $pass, $dbname);
    // Verificará la conexión
    if ($conexion->connect_error) { // Si hay un error de conexión, mostrara un mensaje y parará la ejecución
        die("Conexión Fallida: " . $conexion->connect_error);
    } else { // Si la conexión es exitosa, puedes mostrar un mensaje o simplemente continuar con el resto del código
        echo "Conexión Exitosa";
    }
    ?>
