<?php 
require_once __DIR__ . '/../src/controller/tarea_controller.php';
require_once __DIR__ . '/../src/model/tarea_model.php';

$modelT = new ModelT();
$controllerT = new ControllerT($modelT);

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';

?>
