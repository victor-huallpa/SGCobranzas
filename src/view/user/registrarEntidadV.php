<?php
session_start();
if(isset($_SESSION['crearE'])){//mensaje
    echo $_SESSION['crearE'];
    unset($_SESSION['crearE']);
}else{
    echo 'llegaste aqui';
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion']) && $_GET['accion'] === 'retroceder') {
    header('Location: registroOCV.php');
    $_SESSION['datosE'] = '';
    exit(); // Es recomendable usar exit() después de header() para detener el script
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>regsitrar entidad</title>
</head>
<body>
    REGISTRAR ENTIDAD: </BR>
    <form action="../../controller/regsitrarEController.php" method="post">
        <input type="text" name="nombreE" id="" placeholder="Nombre de la entidad" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['nombreE'])?$_SESSION['datosE']['nombreE']:'');?>"> <br>

        <input type="text" name="direccion" id="" placeholder="Direccion" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['direccion'])?$_SESSION['datosE']['direccion']:'');?>"><br>
        <input type="number" name="rucE" id="" placeholder="RUC" min="10000000000" max="99999999999" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['rucE'])?$_SESSION['datosE']['rucE']:'');?>"> <br>
        <br>
        DATOS JEFE ALAMCEN <br>
        <input type="text" name="nombreJA" id="" placeholder="nombres jefe almacen" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['nombreJA'])?$_SESSION['datosE']['nombreJA']:'');?>"> <br>
        <input type="text" name="apellidoJA" id="" placeholder="apellidos jefe almacen" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['apellidoJA'])?$_SESSION['datosE']['apellidoJA']:'');?>"> <br>
        <input type="number" name="celular" id="" placeholder="celular" min="100000000" max="999999999" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['celular'])?$_SESSION['datosE']['celular']:'');?>"> <br>
        <a href="?accion=retroceder">retroceder</a>
        <input type="submit" value="registrar entidad" name="entidadR">
    </form>
</body>
</html>