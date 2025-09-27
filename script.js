// Función para mostrar un mensaje emergente
function mostrarMensaje() {
  alert("¡Hola! Has hecho clic en el primer botón 🎉");
}

// Función para cambiar el color de fondo de la página
function cambiarColor() {
  const colores = ["#4d7ca9ff", "#578bbeff", "#3e6c31ff", "#19661dff"];
  const aleatorio = colores[Math.floor(Math.random() * colores.length)];
  document.body.style.background = `linear-gradient(135deg, ${aleatorio}, #c23131ff)`;
}

 function publicar() {
      const fotoInput = document.getElementById("foto");
      const descripcion = document.getElementById("descripcion").value;
      const caracteristica = document.getElementById("caracteristica").value;

      // Crear contenedor de publicación
      const post = document.createElement("div");
      post.classList.add("post");

      // Si hay foto, mostrarla
      if (fotoInput.files.length > 0) {
        const img = document.createElement("img");
        img.src = URL.createObjectURL(fotoInput.files[0]);
        post.appendChild(img);
        img.width = 500;  // ancho
        img.height = 600; // alto
      }

      // Agregar descripción
      if (descripcion.trim() !== "") {
        const desc = document.createElement("p");
        desc.textContent = descripcion;
        post.appendChild(desc);
      }

      // Agregar característica
      const car = document.createElement("p");
      car.innerHTML = `<strong>Característica:</strong> ${caracteristica}`;
      post.appendChild(car);

      // Insertar publicación en el contenedor
      document.getElementById("publicaciones").appendChild(post);

      // Limpiar formulario
      fotoInput.value = "";
      document.getElementById("descripcion").value = "";
      document.getElementById("caracteristica").selectedIndex = 0;
    }