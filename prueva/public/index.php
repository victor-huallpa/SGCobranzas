<?php

require_once __DIR__ . '/../src/controller/controlador-tarea.php';
require_once __DIR__ . '/../src/model/modelo-tarea.php';

// Instancias del modelo y controlador
$modeloTarea = new ModeloTarea();
$controladorTarea = new ControladorTarea($modeloTarea);

// Determina la acción a realizar en base a la URL
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';

switch ($accion) {
    case 'listar':
        $controladorTarea->listarTareas();
        break;
    case 'agregar':
        $controladorTarea->agregarTarea();
        break;
    case 'completar':
        // Validar entrada para id
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            echo 'ID de tarea no válido';
            exit;
        }

        $id = intval($_GET['id']); // Convertir a entero

        try {
            $controladorTarea->completarTarea($id);
        } catch (Exception $e) {
            echo 'Error al completar tarea: ' . $e->getMessage();
        }
        break;
    case 'eliminar':
        // Validar entrada para id
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            echo 'ID de tarea no válido';
            exit;
        }

        $id = intval($_GET['id']); // Convertir a entero

        try {
            $controladorTarea->eliminarTarea($id);
        } catch (Exception $e) {
            echo 'Error al eliminar tarea: ' . $e->getMessage();
        }
        break;
    default:
        echo 'Acción no válida';
}
