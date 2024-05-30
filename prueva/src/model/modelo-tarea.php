<?php

require_once __DIR__ . '/../setting/db.php'; // Import database connection function

class ModeloTarea {
    public $tareas = []; // Initialize an empty array to store tasks

    public function obtenerTareas($db) {
        $sql = "SELECT * FROM tareas"; // SQL query to select all tasks
        $stmt = $db->prepare($sql); // Prepare the SQL statement
        $stmt->execute(); // Execute the SQL statement
        $resultados = $stmt->fetchAll(); // Fetch all results
        return $resultados; // Return the array of tasks
    }

    public function agregarTarea($descripcion, $db) {
        $sql = "INSERT INTO tareas (descripcion, completada) VALUES (?, ?)"; // SQL query to insert a new task
        $stmt = $db->prepare($sql); // Prepare the SQL statement
        $stmt->execute([$descripcion, intval(false)]); // Bind values and execute
    }

    public function completarTarea($id, $db) {
        $sql = "UPDATE tareas SET completada = TRUE WHERE id = ?"; // SQL query to mark a task as completed
        $stmt = $db->prepare($sql); // Prepare the SQL statement
        $stmt->execute([$id]); // Bind the task ID and execute
    }

    public function eliminarTarea($id, $db) {
        $sql = "DELETE FROM tareas WHERE id = ?"; // SQL query to delete a task
        $stmt = $db->prepare($sql); // Prepare the SQL statement
        $stmt->execute([$id]); // Bind the task ID and execute
    }
}
