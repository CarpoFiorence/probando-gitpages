<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$email = $_POST['email'];

$sql = "INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php?status=ok");
    exit;
} else {
    header("Location: index.php?status=error");
    exit;
}

$conn->close();
?>
