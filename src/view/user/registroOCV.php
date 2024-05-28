<?php
session_start();
if(isset($_SESSION['crearOC'])){
    echo $_SESSION['crearOC'];
    // session_destroy();
    $_SESSION['crearOC'] = '';
}else{
    echo 'llegaste aqui';
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion'])) {
    if( $_GET['accion'] === 'proveedorS'){
        header('Location: registrarProveedorV.php');
        exit();
    }elseif( $_GET['accion'] === 'entidadS'){
        header('Location: registrarEntidadV.php');
        exit();
    }
    // Es recomendable usar exit() después de header() para detener el script
}


?>
<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../../controller/registroOCController.php" method="post" enctype="multipart/form-data" accept="application/pdf">
    <?php if(true){?>
        <input type="number" name="numeroOC" placeholder="numero oc" value="<?php echo isset($_SESSION['datosOC']['numeroOC']) ? $_SESSION['datosOC']['numeroOC'] : ''; ?>">
        <input type="text" name="montoA" placeholder="monto adeudo" value="<?php echo isset($_SESSION['datosOC']['montoA']) ? $_SESSION['datosOC']['montoA'] : ''; ?>">
        <input type="text" name="expeS" placeholder="expe siaf" value="<?php echo isset($_SESSION['datosOC']['expeS']) ? $_SESSION['datosOC']['expeS'] : ''; ?>">
        <input type="text" name="numeroG" placeholder="numero guia" value="<?php echo isset($_SESSION['datosOC']['numeroG']) ? $_SESSION['datosOC']['numeroG'] : ''; ?>">
        <input type="text" name="numeroF" placeholder="n° factura" value="<?php echo isset($_SESSION['datosOC']['numeroF']) ? $_SESSION['datosOC']['numeroF'] : ''; ?>">
        <input type="number" name="unidadEje" placeholder="unidad ejecutora" value="<?php echo isset($_SESSION['datosOC']['unidadEje']) ? $_SESSION['datosOC']['unidadEje'] : ''; ?>">
        <br> fecha internamiento <br>
        <input type="date" name="fechaI" placeholder="fecha internamiento" value="<?php echo isset($_SESSION['datosOC']['fechaI']) ? $_SESSION['datosOC']['fechaI'] : ''; ?>">
        <br> fecha vencimiento <br>
        <input type="date" name="fechaV" placeholder="fecha vencimiento" value="<?php echo isset($_SESSION['datosOC']['fechaV']) ? $_SESSION['datosOC']['fechaV'] : ''; ?>">
        <br>
        fase <br>
        <select name="fase">
            <option value="" selected>[seleccionar fase]</option>
            <option value="COMPROMISO" <?php echo (isset($_SESSION['datosOC']['fase']) && $_SESSION['datosOC']['fase'] == 'COMPROMISO') ? 'selected' : ''; ?>>COMPROMISO</option>
            <option value="DEVENGADO" <?php echo (isset($_SESSION['datosOC']['fase']) && $_SESSION['datosOC']['fase'] == 'DEVENGADO') ? 'selected' : ''; ?>>DEVENGADO</option>
            <option value="GIRADO" <?php echo (isset($_SESSION['datosOC']['fase']) && $_SESSION['datosOC']['fase'] == 'GIRADO') ? 'selected' : ''; ?>>GIRADO</option>
        </select>
        <br>
        estado <br>
        <select name="estado">
            <option value="" selected>[seleccionar estado]</option>
            <option value="P" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'P') ? 'selected' : ''; ?>>P - PENDIENTE</option>
            <option value="N" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'N') ? 'selected' : ''; ?>>N - HABILITADO PARA TRANSMISION</option>
            <option value="T" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'T') ? 'selected' : ''; ?>>T - TRANSMITIDO</option>
            <option value="A" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'A') ? 'selected' : ''; ?>>A - APROBADO</option>
            <option value="R" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'R') ? 'selected' : ''; ?>>R - RECHAZADO</option>
        </select>
        <br> entidad <br>
        <select name="entidad">
            <option value="" selected>[seleccionar entidad]</option>
        <?php foreach ($_SESSION['entidades'] as $entidad): ?>
            <option value="<?php echo htmlspecialchars($entidad); ?>" <?php echo (isset($_SESSION['datosOC']['entidad']) && $_SESSION['datosOC']['entidad'] == $entidad) ? 'selected' : ''; ?>><?php echo htmlspecialchars($entidad); ?></option>
        <?php endforeach; ?>
        </select> <a href="?accion=entidadS">añadir entidad</a>
        <br>
        PROVEEDOR <br>
        <select name="proveedor">
            <option value="" selected>[seleccionar proveedor]</option>
        <?php foreach ($_SESSION['empresas'] as $empresa): ?>
            <option value="<?php echo htmlspecialchars($empresa); ?>" <?php echo (isset($_SESSION['datosOC']['proveedor']) && $_SESSION['datosOC']['proveedor'] == $empresa) ? 'selected' : ''; ?>><?php echo htmlspecialchars($empresa); ?></option>
        <?php endforeach; ?>
        </select> <a href="?accion=proveedorS">añadir proveedor</a>
        <br>
        <input type="file" name="OCpdf" accept=".pdf" id="" placeholder="subir Orden Compra">
        <br>
        <textarea name="observacionOC" class="form-control" rows="3"><?php echo isset($_SESSION['datosOC']['observacionOC']) ? $_SESSION['datosOC']['observacionOC'] : ''; ?></textarea>
        <br>
        <input type="submit" value="enviar">
    <?php }?>
    </form>
</body>
</html>