<!DOCTYPE html>
<html lang="es"></html>
<html>
     <meta charset="UTF-8">
    <link rel="stylesheet" href="back.css">
<head> Pagina web </head>
 <h1>Mis botones interactivos</h1>

  <div class="container">
    <button onclick="mostrarMensaje()">Mostrar mensaje</button>
    <button class="light" onclick="cambiarColor()">Cambiar color de fondo</button>
  </div>


  <h2>Registrar Usuario</h2>
  <form action="guardar.php" method="POST">
      <input type="text" name="nombre" placeholder="Nombre" required>
      <input type="email" name="email" placeholder="Email" required>
      <button type="submit">Guardar</button>
  </form>

  


  <div class="card">
    <h2>Nueva publicación</h2>
  <form action="guardar_publicaciones.php" method="POST" enctype="multipart/form-data">
    <textarea name="descripcion" placeholder="Descripción" required></textarea>
    <select name="caracteristica" required>
        <option value="Creatividad">Creatividad</option>
        <option value="Originalidad">Originalidad</option>
        <option value="Claridad">Claridad</option>
    </select>
   <label for="imagen">Subir imagen:</label>
    <input type="file" name="imagen" accept="image/*" required>
    <button type="submit">Publicar</button>
  </form>

  <hr>
  <h2>Feed de Publicaciones</h2>

  <?php
  include("conexion.php"); // Se asegura de incluir conexión solo una vez

  $sql = "SELECT * FROM publicaciones ORDER BY id DESC"; // Mostrar más recientes primero
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
      echo '<div class="feed">';
      while($fila = $result->fetch_assoc()) {
          echo '<div class="publicacion">';
          echo '<p><strong>Característica:</strong> ' . htmlspecialchars($fila['caracteristica']) . '</p>';
          echo '<p>' . htmlspecialchars($fila['descripcion']) . '</p>';

          // ✅ Cambié la validación para asegurar que la imagen exista y se muestre siempre con la clase img-feed
          if (!empty($fila['imagen']) && file_exists($fila['imagen'])) {
              echo '<img class="img-feed" src="' . htmlspecialchars($fila['imagen']) . '" alt="Imagen">';
          }

          echo '</div>'; // cierre del div.publicacion
      }
      echo '</div>'; // cierre del div.feed
  } else {
      echo '<p style="text-align:center;">No hay publicaciones aún.</p>';
  }

  $conn->close();
  ?>


  

  <!-- Enlazar el JavaScript externo -->
  <script src="script.js"></script>
</body>





</html>