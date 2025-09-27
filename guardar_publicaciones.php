<?php
include("conexion.php");

if (isset($_POST['descripcion']) && isset($_POST['caracteristica']) && isset($_FILES['imagen'])) {
    $descripcion = $_POST['descripcion'];
    $caracteristica = $_POST['caracteristica'];

    // Carpeta donde se guardarán las imágenes
    $carpeta_destino = "uploads/";

    // Crear carpeta si no existe
    if (!is_dir($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);
    }

    // Nombre del archivo con la ruta final
    $archivo_destino = $carpeta_destino . basename($_FILES["imagen"]["name"]);

    // Mover el archivo desde la carpeta temporal a la carpeta destino
    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $archivo_destino)) {
        // Guardar ruta en la base de datos
        $sql = "INSERT INTO publicaciones (descripcion, caracteristica, imagen) 
                VALUES ('$descripcion', '$caracteristica', '$archivo_destino')";

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php?status_pub=ok");
            exit;
        } else {
            header("Location: index.php?status_pub=error");
            exit;
        }
    } else {
        header("Location: index.php?status_pub=error_upload");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}

$conn->close();
?>
