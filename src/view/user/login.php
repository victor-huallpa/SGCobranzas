<?php 
session_start();
if ($_SESSION['mensaje'] === 'imprimir'){
	echo "<script> alert('usuario o contraseña incorrecto');</script>"; 
	$_SESSION['mensaje'] = '';
}
if (!empty($_SESSION ['mensajeSecion'])){
	echo $_SESSION ['mensajeSecion'];
	unset($_SESSION ['mensajeSecion']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>LogIn</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="stylesheet" href="/SGCobranzas/public/css/main.css">
</head>
<body>
	<div class="full-box login-container cover">
		<div class="login-container">
			<label for="" class="textoindex">
				<img src="/SGCobranzas/public/assets/img/perusisw.png" alt="Logo" class=""> <br> <!-- Agrega esta línea para el logo -->
				<strong>SISTEMA DE GESTION DE COBRANZAS</strong>
			</label>
		</div>	
		<form action="../../controller/loginController.php" method="POST" class="logInForm">
			<p class="text-center text-muted"><i class="zmdi zmdi-account-circle zmdi-hc-5x"></i></p>
			<p class="text-center text-muted text-uppercase">Inicia sesión con tu cuenta</p>
			<div class="form-group label-floating">
				<label class="control-label" for="UserName">Usuario   
				<?php if (isset($_SESSION['errores']['usuarioU'])):
			  		echo $_SESSION['errores']['usuarioU']; 
				endif; ?>
				</label>
			  	<input name="usuario" class="form-control" id="UserName" type="text"
					value=
					"<?php if (isset($_SESSION['contentU']['user'])):
						echo $_SESSION['contentU']['contentU']; 
					endif; ?>">
			  	<p class="help-block">Escribe tú nombre de usuario</p>
			  	
			</div>
			<div class="form-group label-floating">
				<label class="control-label" for="UserPass">Contraseña
					<?php if (isset($_SESSION['errores']['passU'])):
						echo $_SESSION['errores']['passU'];
					endif; ?>
				</label>
			  	<input name="passU" class="form-control" id="UserPass" type="text">
			  	<p class="help-block">Escribe tú contraseña</p>
			</div>
			<div class="form-group text-center">
				<input type="submit" name="btnIniciar" value="Iniciar sesión" class="btn btn-info" style="color: #FFF;">
			</div>
		</form>
	<?php
    // Limpiar errores después de mostrarlos
    unset($_SESSION['errores']);
    ?>
	</div>
	<!--====== Scripts -->
	<script src="/SGCobranzas/public/js/jquery-3.1.1.min.js"></script>
	<script src="/SGCobranzas/public/js/bootstrap.min.js"></script>
	<script src="/SGCobranzas/public/js/material.min.js"></script>
	<script src="/SGCobranzas/public/js/ripples.min.js"></script>
	<script src="/SGCobranzas/public/js/sweetalert2.min.js"></script>
	<script src="/SGCobranzas/public/js/jquery.mCustomScrollbar.concat.min.js"></script>
	<script src="/SGCobranzas/public/js/main.js"></script>
	<script>
		$.material.init();
	</script>
</body>
</html>