<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>LogIn</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="stylesheet" href="/SGCobranzas/public/resources/css/main.css">
</head>
<body>
	<div class="full-box login-container cover">
		<div class="login-container">
			<label for="" class="textoindex">
				<img src="/SGCobranzas/public/resources/assets/img/perusisw.png" alt="Logo" class=""> <br> <!-- Agrega esta línea para el logo -->
				<strong>SISTEMA DE GESTION DE COBRANZAS</strong>
			</label>
		</div>	
        //formulario
        <form action="../../controller/Clogin.php" method="POST" class="logInForm">
			<p class="text-center text-muted"><i class="zmdi zmdi-account-circle zmdi-hc-5x"></i></p>
			<p class="text-center text-muted text-uppercase">Inicia sesión con tu cuenta</p>
			<div class="form-group label-floating">
				<label class="control-label" for="UserName">Usuario   
				<?php
			  		if (isset($_SESSION['mensajeU'])) {
						echo htmlspecialchars($_SESSION['mensajeU']);
						unset($_SESSION['mensajeU']);
					}
				?>
				</label>
			  	<input name="usuario" class="form-control" id="UserName" type="text"
					value="<?php if(isset($_SESSION['usuario']['user'])):
						echo htmlspecialchars($_SESSION['usuario']['user']);
					endif; ?>">
			  	<p class="help-block">Escribe tú nombre de usuario</p>
			  	
			</div>
			<div class="form-group label-floating">
				<label class="control-label" for="UserPass">Contraseña
				<?php
					if (isset($_SESSION['mensajeC'])) {
						echo htmlspecialchars($_SESSION['mensajeC']);
						unset($_SESSION['mensajeC']);
					} 
				?>
				</label>
			  	<input name="passU" class="form-control" id="UserPass" type="text" 
				value="<?php if (isset($_SESSION['usuario']['pass'])):
						echo htmlspecialchars($_SESSION['usuario']['pass']);
				endif; ?>">
			  	<p class="help-block">Escribe tú contraseña</p>
			</div>
			<div class="form-group text-center">
				<input type="submit" name="btnIniciar" value="Iniciar sesión" class="btn btn-info" style="color: #FFF;">
			</div>
		</form>
	</div>
	<!--====== Scripts -->
	<script src="/SGCobranzas/public/resources/js/jquery-3.1.1.min.js"></script>
	<script src="/SGCobranzas/public/resources/js/bootstrap.min.js"></script>
	<script src="/SGCobranzas/public/resources/js/material.min.js"></script>
	<script src="/SGCobranzas/public/resources/js/ripples.min.js"></script>
	<script src="/SGCobranzas/public/resources/js/sweetalert2.min.js"></script>
	<script src="/SGCobranzas/public/resources/js/jquery.mCustomScrollbar.concat.min.js"></script>
	<script src="/SGCobranzas/public/resources/js/main.js"></script>
	<script>
		$.material.init();
	</script>
</body>
<?php 
unset($_SESSION['usuario']['pass']);
unset($_SESSION['usuario']['user']);
?>
</html>