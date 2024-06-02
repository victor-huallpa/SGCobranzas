<?php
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
</body>
</html>