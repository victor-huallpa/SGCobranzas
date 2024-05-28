<?php
session_start();
if(isset($_SESSION['crearP'])){//mensaje
    echo $_SESSION['crearP'];
    $_SESSION['crearP'] = '';
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion']) && $_GET['accion'] === 'retroceder') {
    $_SESSION['datosP'] = '';
    header('Location: registroOCV.php');
    exit(); // Es recomendable usar exit() después de header() para detener el script
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../../controller/registroPController.php" method="post">
        DATOS PROVEEDOR: <br>
        <input type="text" name="nombreP" id="" placeholder="nombre proveedor" value="<?php echo htmlspecialchars(isset($_SESSION['datosP']['nombreP'])?$_SESSION['datosP']['nombreP']:'');?>"> <br>
        <input type="text" name="direccionP" id="" placeholder="direccion del proveedor" value="<?php echo htmlspecialchars(isset($_SESSION['datosP']['direccionP'])?$_SESSION['datosP']['direccionP']:'');?>"> <br>
        <input type="number" name="rucP" id="" placeholder="ruc proveedor" min="10000000000" max="99999999999" value="<?php echo htmlspecialchars(isset($_SESSION['datosP']['rucP'])?$_SESSION['datosP']['rucP']:'');?>"> <br>
        <a href="?accion=retroceder">retroceder</a>
        <input type="submit" value="agregar proveedor" name="proveedroR">
    </form>
</body>
</html>