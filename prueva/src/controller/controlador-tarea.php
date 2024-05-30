<?php

require_once __DIR__ . '/../setting/db.php'; // Import database connection function
require_once __DIR__ . '/../model/modelo-tarea.php'; // Import task model

class ControladorTarea {

  private $modeloTarea;

  public function __construct(ModeloTarea $modeloTarea) {
    $this->modeloTarea = $modeloTarea;
  }

  public function listarTareas() {
    $db = obtenerConexionBD(); // Get database connection
    $tareas = $this->modeloTarea->obtenerTareas($db); // Get tasks from model
    require __DIR__ . '/../view/vista-lista-tareas.php'; // Load list view, passing tasks
  }

  public function agregarTarea() {
    if (isset($_POST['nuevaTarea'])) {
      $db = obtenerConexionBD(); // Get database connection
      $this->modeloTarea->agregarTarea($_POST['nuevaTarea'], $db); // Add task to model
      header('Location: index.php'); // Redirect to main page
    }
    require __DIR__ . '/../view/vista-agregar-tarea.php'; // Load add view
  }

  public function completarTarea($id) {
    $db = obtenerConexionBD(); // Get database connection

    // Ensure ID is received and numeric before processing
    if (isset($id) && is_numeric($id)) {
        $this->modeloTarea->completarTarea($id, $db); // Complete task in model
        header('Location: index.php?accion=listar'); // Redirect to main page
    } else {
        echo "Error: ID de tarea inválido"; // Handle invalid ID
    }
  }

  public function eliminarTarea($id) {
    $db = obtenerConexionBD(); // Get database connection

    // Ensure ID is received and numeric before processing
    if (isset($id) && is_numeric($id)) {
        $this->modeloTarea->eliminarTarea($id, $db); // Delete task in model
        header('Location: index.php?accion=listar'); // Redirect to main page
    } else {
        echo "Error: ID de tarea inválido"; // Handle invalid ID
    }
  }
}
