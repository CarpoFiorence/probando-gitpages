<?php
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "mi_base";

$conn = new mysqli($host, $usuario, $password, $base_datos);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
