<?php
require_once __DIR__ . '/../model/tarea_model.php';


$modeloTarea = new TareaModel();

$tareas = $modeloTarea->obtenerTareas();
require_once __DIR__ . '/../view/lista_tareas.php';
require_once __DIR__ . '/../view/agregar_tarea.php';

?>
