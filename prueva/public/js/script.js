// Función para completar tareas utilizando AJAX
function completarTarea(idTarea) {
  // Crea un objeto XMLHttpRequest para peticiones AJAX
  const xhr = new XMLHttpRequest();

  // Define la función que maneja la respuesta del servidor
  xhr.onload = function() {
      // Si la respuesta es exitosa (código de estado 200) y el texto de respuesta indica éxito
      if (xhr.status === 200 && xhr.responseText === "Tarea completada con éxito") {
          // Actualiza la interfaz de usuario para reflejar la tarea completada
          const elementoTarea = document.querySelector(`#tarea-${idTarea}`);
          if (elementoTarea) {
              elementoTarea.classList.add('completada');
              const botonCompletar = elementoTarea.querySelector('.btn-completar');
              if (botonCompletar) {
                  botonCompletar.disabled = true;
              }
          }
      } else {
          // Muestra un mensaje de error en la consola si la respuesta no es la esperada
          console.error('Error al completar la tarea:', xhr.statusText);
      }
  };

  // Abre una conexión POST al servidor
  xhr.open('POST', 'index.php?accion=completar');

  // Define el tipo de contenido de la solicitud
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

  // Envía la solicitud AJAX con el ID de la tarea como datos
  xhr.send(`id=${idTarea}`);
}

// Agrega el evento de clic a todos los botones de completar tarea
document.querySelectorAll('.btn-completar').forEach(btn => {
  btn.addEventListener('click', function(event) {
      event.preventDefault(); // Previene la acción predeterminada del enlace

      const idTarea = this.dataset.taskId; // Obtiene el ID de la tarea desde el atributo data-task-id
      completarTarea(idTarea); // Llama a la función completarTarea con el ID de la tarea
  });
});
