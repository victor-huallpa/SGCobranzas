<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Tarea</title>
    <link rel="stylesheet" href="css/estilos1.css">
    <script src="js/script.js"></script>
</head>
<body>
    <div class="container">
        <h1>Agregar Tarea</h1>
        <form action="index.php?accion=agregar" method="post">
            <label for="nuevaTarea">Nueva Tarea:</label>
            <input type="text" name="nuevaTarea" id="nuevaTarea" required>
            <button type="submit">Agregar</button>
        </form>
        <?php if (isset($_GET['id'])) { ?>
            <p>Tarea agregada con éxito. ID: <?php echo $_GET['id']; ?></p>
        <?php } ?>
        <a href="index.php">Volver a la lista</a>
    </div>
</body>
</html>
