
<?php
$conexion = new mysqli("localhost", "root", "", "practica");

if ($conexion->connect_error) {
    die("Conexion fallida: " . $conexion->connect_error);
}
?>

