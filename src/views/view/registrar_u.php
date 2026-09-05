<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
?>
<!-- Content page-->
	<section class="full-box dashboard-contentPage">
		<!-- NavBar -->
		<nav class="full-box dashboard-Navbar">
			<ul class="full-box list-unstyled text-right">
				<li class="pull-left">
					<a href="#!" class="btn-menu-dashboard"><i class="zmdi zmdi-more-vert"></i></a>
				</li>
			</ul>
		</nav>
		
		<!-- Content page -->
		<div class="container-fluid">
			<div class="page-header">
			<h1 class="text-titles"><i class="zmdi zmdi-account-add zmdi-hc-fw"></i> Administración <small>REGISTRAR USUARIO</small></h1>
			</div>
			<p class="lead">Ingrese los datos personales y de acceso para el nuevo usuario</p>
		</div>
		
		<!-- Panel registrar usuario -->
		<div class="container-fluid">
			<div class="panel panel-danger">
				<div class="panel-heading">
					<h3 class="panel-title"><i class="zmdi zmdi-account-add"></i> &nbsp; NUEVO USUARIO</h3>
				</div>
				<div class="panel-body">
					<form action="#!" method="POST">
						<!-- DATOS PERSONALES -->
						<fieldset>
							<legend><i class="zmdi zmdi-account"></i> &nbsp; Información Personal</legend>
							<div class="container-fluid">
								<div class="row">
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Nombres</label>
											<input class="form-control" type="text" name="nombre" required maxlength="100">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Apellidos</label>
											<input class="form-control" type="text" name="apellido" required maxlength="100">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">DNI</label>
											<input class="form-control" type="number" name="dni" required min="10000000" max="99999999">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Celular</label>
											<input class="form-control" type="text" name="celular" required maxlength="10">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Correo Electrónico</label>
											<input class="form-control" type="email" name="correo" maxlength="100">
										</div>
									</div>
								</div>
							</div>
						</fieldset>
						<br>
						<!-- DATOS DE ACCESO -->
						<fieldset>
							<legend><i class="zmdi zmdi-key"></i> &nbsp; Información de Credenciales</legend>
							<div class="container-fluid">
								<div class="row">
									<div class="col-xs-12 col-sm-4">
										<div class="form-group label-floating">
											<label class="control-label">Nombre de Usuario</label>
											<input class="form-control" type="text" name="usuario" required maxlength="100">
										</div>
									</div>
									<div class="col-xs-12 col-sm-4">
										<div class="form-group label-floating">
											<label class="control-label">Contraseña</label>
											<input class="form-control" type="password" name="contrasenia" required maxlength="100">
										</div>
									</div>
									<div class="col-xs-12 col-sm-4">
										<div class="form-group label-floating">
											<label class="control-label">Privilegio</label>
											<select name="privilegio" class="form-control" required>
												<option value="" disabled selected>Seleccione</option>
												<option value="ADMIN">ADMIN</option>
												<option value="MASTER">MASTER</option>
											</select>
										</div>
									</div>
								</div>
							</div>
						</fieldset>
						<p class="text-center" style="margin-top: 20px;">
							<button type="submit" class="btn btn-danger btn-raised btn-sm"><i class="zmdi zmdi-floppy"></i> Registrar Usuario</button>
						</p>
					</form>
				</div>
			</div>
		</div>
	</section>
<?php 
session_write_close();
?>
