<?php
class TareaModel {
    public function obtenerTareas() {
        // Lógica para obtener las tareas desde la base de datos o algún otro origen de datos
        return array(
            array('id' => 1, 'descripcion' => 'Tarea 1', 'completada' => false),
            array('id' => 2, 'descripcion' => 'Tarea 2', 'completada' => true)
        );
    }
}
?>
