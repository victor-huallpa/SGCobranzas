<?php
session_name('inicio_sesion');
session_start();
if(!empty($_SESSION['mensaje'])){
	$mensaje = $_SESSION['mensaje'];
	// unset($_SESSION['mensaje']);
}exit();
?>

<body>
	<div class="full-box login-container cover">
		<div class="login-container">
			<label for="" class="textoindex">
				<img src="/SGCobranzas/public/resources/assets/img/perusisw.png" alt="Logo" class=""> <br> 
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
			  		echo $_SESSION['mensajeU']?htmlspecialchars($_SESSION['mensajeU']):''; 
				?>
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
				<?php
			  		echo $_SESSION['mensajeC']?htmlspecialchars($_SESSION['mensajeC']):''; 
				?>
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
</body>
</html>