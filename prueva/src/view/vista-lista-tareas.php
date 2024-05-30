<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tareas</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="js/script.js"></script>

</head>
<body>
    <div class="container">
        <h1>Lista de Tareas</h1>
        <?php if (empty($tareas)): ?>
            <div class="notification">¡No hay tareas pendientes!</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Descripción</th>
                        <th>Completada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tareas as $tarea): ?>
                        <tr>
                            <td><?php echo $tarea['id']; ?></td>
                            <td><?php echo $tarea['descripcion']; ?></td>
                            <td><?php echo $tarea['completada'] ? 'Sí' : 'No'; ?></td>
                            <td>
                                <a class="btn-completar" href="index.php?accion=completar&id=<?php echo $tarea['id']; ?>">Completar</a>
                                <a class="btn-eliminar" href="index.php?accion=eliminar&id=<?php echo $tarea['id']; ?>">Eliminar</a>
                            </td>
                            <!-- <td>
                                <a class="btn-completar" data-task-id="<?php echo $tarea['id']; ?>" href="javascript:void(0);">Completar</a>
                                <a class="btn-eliminar" href="index.php?accion=eliminar&id=<?php echo $tarea['id']; ?>">Eliminar</a>
                            </td> -->
                                                
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <a href="index.php?accion=agregar" class="btn-agregar">Agregar Tarea</a>
    </div>
</body>
</html>
