<?php
session_name('inicio_sesion');
session_start();
?>
	<!-- Content page-->
	<section class="full-box dashboard-contentPage">
		<!-- NavBar -->
		<nav class="full-box dashboard-Navbar">
			<ul class="full-box list-unstyled text-right">
				<li class="pull-left">
					<a href="#!" class="btn-menu-dashboard"><i class="zmdi zmdi-more-vert"></i></a>
				</li>
				<li>
					<a href="search.html" class="btn-search">
						<i class="zmdi zmdi-search"></i>
					</a>
				</li>
			</ul>
		</nav>
		<!-- Panel mis datos -->
		<section>
			<div class="container-fluid">
				<div class="page-header">
					<h1 class="text-titles"><i class="zmdi zmdi-account-circle zmdi-hc-fw"></i> MIS DATOS</small></h1>
				</div>
				<div class="panel panel-danger">
					<div class="panel-heading">
						<h3 class="panel-title"><i class="zmdi zmdi-refresh"></i> &nbsp; MIS DATOS</h3>
					</div>
					<div class="panel-body">
						<form>
							<fieldset class="col-xs-6">
								<legend><i class="zmdi zmdi-account-box"></i> &nbsp; Información personal</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Nombres</label>
												<input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['datos_u'][1])?>" readonly>
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Apellido</label>
												<input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['datos_u'][2])?>" readonly>
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">DNI</label>
												<input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['datos_u'][3])?>" readonly>
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Celular</label>
												<input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['datos_u'][4])?>" readonly>
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Correo</label>
												<input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['datos_u'][5])?>" readonly>
											</div>
										</div>
									</div>								
								</div>
							</fieldset>
							<fieldset class="col-xs-6">
								<legend><i class="zmdi zmdi-key"></i> &nbsp; Datos de la cuenta</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Usuario</label>
												<input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['datos_u'][6])?>" readonly>
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Contraseña</label>
												<input type="password" class="form-control" value="••••••••••••" readonly>
											</div>
										</div>

										<div class="col-xs-12 text-center">
											<img src="./resources/assets/img/perusisw.png" alt="Logo Perusis SAC" class="img-thumbnail">
										</div>
									</div>
								</div>
							</fieldset>
						</form>
					</div>
				</div>
			</div>
		</section>		
	</section>