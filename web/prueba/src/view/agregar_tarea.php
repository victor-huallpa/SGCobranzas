<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Tarea</title>
    <link rel="stylesheet" href="../public/css/estilos1.css">
</head>
<body>
    <div class="container">
        <h1>Agregar Tarea</h1>
        <form action="../public/index.php?accion=agregar" method="post">
            <label for="nuevaTarea">Nueva Tarea:</label>
            <input type="text" name="nuevaTarea" id="nuevaTarea" required>
            <button type="submit">Agregar</button>
        </form>
        <?php if (isset($_GET['id'])) { ?>
            <p>Tarea agregada con éxito. ID: <?php echo $_GET['id']; ?></p>
        <?php } ?>
        <a href="../public/index.php">Volver a la lista</a>
        <button id="agregarTarea">Agregar Tarea</button>
    </div>
    <script src="../public/js/script.js"></script>
</body>
</html>
