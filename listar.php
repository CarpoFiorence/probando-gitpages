<?php
include("conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios y Publicaciones</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background-color: #555; color: #fff; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        img { max-width: 150px; max-height: 150px; }
    </style>
</head>
<body>

<h1 style="text-align:center;">Usuarios</h1>
<table>
<tr><th>ID</th><th>Nombre</th><th>Email</th></tr>
<?php
$result = $conn->query("SELECT * FROM usuarios");
if ($result->num_rows > 0) {
    while($fila = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".htmlspecialchars($fila['id'])."</td>";
        echo "<td>".htmlspecialchars($fila['nombre'])."</td>";
        echo "<td>".htmlspecialchars($fila['email'])."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No hay usuarios</td></tr>";
}
?>
</table>

<h1 style="text-align:center;">Publicaciones</h1>
<table>
<tr><th>ID</th><th>Descripción</th><th>Característica</th><th>Imagen</th></tr>
<?php
$result = $conn->query("SELECT * FROM publicaciones");
if ($result->num_rows > 0) {
    while($fila = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".htmlspecialchars($fila['id'])."</td>";
        echo "<td>".htmlspecialchars($fila['descripcion'])."</td>";
        echo "<td>".htmlspecialchars($fila['caracteristica'])."</td>";
        echo "<td><img src='".htmlspecialchars($fila['imagen'])."' alt='Imagen'></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No hay publicaciones</td></tr>";
}
$conn->close();
?>
</table>

</body>
</html>
