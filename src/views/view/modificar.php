<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
// unset($_SESSION['mostrar']);
if(empty($_SESSION['mostrar']) && $_SESSION['mostrar'] != 'mostrar'){
	header('location: ../src/controller/Cmodificar.php ');
}
else{
	unset($_SESSION['mostrar']);
}
if($_SERVER['REQUEST_METHOD'] === 'GET'){
	if(isset($_GET['navegacion'])){
		$_SESSION['navegar'] = $_GET['navegacion'];
		unset($_GET['navegacion']);
		// echo "<script>alert('".$_SESSION['navegar']."')</script>";	
	}
}
?>
	<!-- Content page-->
	<section class="full-box dashboard-contentPage">
	<!-- NavBar -->
	<nav class="full-box dashboard-Navbar">
		<ul class="full-box list-unstyled text-right">
		<li class="pull-left">
			<a href="#!" class="btn-menu-dashboard"
			><i class="zmdi zmdi-more-vert"></i
			></a>
		</li>
		<!-- <li>
			<a href="search.html" class="btn-search">
			<i class="zmdi zmdi-search"></i>
			</a>
		</li> -->
		</ul>
	</nav>

	<!--Gestionar OC-->
	<div class="container-fluid">
		<div class="page-header">
			<h1 class="text-titles">
				<i class="zmdi zmdi-account zmdi-hc-fw"></i> Gestionar
				<small>ORDENES DE COMPRA</small>
			</h1>
		</div>
	</div>
	<!--Buscar de OC-->
	<div class="container-fluid">
		<div class="panel panel-danger">
			<div class="panel-heading">
				<h3 class="panel-title">
					<i class="zmdi zmdi-search zmdi-hc-fw"></i> &nbsp; BUSCAR ORDEN DE
					COMPRA
				</h3>
			</div>
			<div class="panel-body">
				<div class="table-responsive">
					<form action="../src/controller/Cmodificar.php" method="POST">
						<div class="col-sm-2">
							<div class="form-group">
								<label class="control-label">N° Orden de Compra</label>
								<input
									class="form-control"
									type="number"
									name="buscaroc"/>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<label class="control-label">Entidad</label>
								<select name="entidad" class="form-control">
									<option value="" disabled selected>Seleccione</option>
							<!-- entidades aqui -->
								<?php foreach ($_SESSION['nombre']['entidad'] as $entidad): ?>
									<option value="<?php echo htmlspecialchars($entidad); ?>" <?php echo (isset($_SESSION['llenos']['entidad']) && $_SESSION['llenos']['entidad'] == $entidad) ? 'selected' : ''; ?>><?php echo htmlspecialchars($entidad); ?></option>
								<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="col-sm-2">
							<div class="form-group">
							<label class="control-label">Fase</label>
							<select name="fase" class="form-control">
								<option value="" disabled selected>Seleccione</option>
								<option value="todosF">Todos</option>
								<option value="compromiso">COMPROMISO</option>
								<option value="devengado">DEVENGADO</option>
								<option value="girado">GIRADO</option>
							</select>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
							<label class="control-label">Estado</label>
							<select name="estado" class="form-control">
								<option value="" disabled selected>Seleccione</option>
								<option value="todosE">Todos</option>
								<option value="P">P - PENDIENTE</option>
								<option value="N">N - HABILITADO PARA TRANSMISION</option>
								<option value="T">T - TRANSMITIDO</option>
								<option value="A">A - APROBADO</option>
								<option value="R">R - RECHAZADO</option>
							</select>
							</div>
						</div>
						<div class="col-sm-2">
							<div class="form-group">
								<p class="text-center">
									<button type="submit" name="filtrar" class="btn btn-danger btn-raised">
										<i class="zmdi zmdi-search"></i> &nbsp; Buscar
									</button>
								</p>
							</div>
						</div>
					</form>
					<ul class="breadcrumb breadcrumb-tabs">
						<li>
							<a href="?navegacion=registrar" class="btn btn-danger">
							<i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ORDEN DE COMPRA
							</a>
						</li>
						<li>
							<a href="https://apps2.mef.gob.pe/consulta-vfp-webapp/consultaExpediente.jspx" class="btn btn-danger" target="_blank">
							<i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; CONSULTAR SIAF
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>	
	</div>

	<!-- Panel listado de Ordenes de Compra -->
	<div class="container-fluid">
		<div class="panel panel-secondary">
			<div class="panel-heading">
				<h3 class="panel-title text-danger">
					<i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; LISTA DE
					ORDENES DE COMPRA
				</h3>
			</div>
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table table-hover text-center" id="lista">
						<thead>
							<tr>
								<th class="text-center">#</th>
								<th class="text-center">N° OC</th>
								<th class="text-center">ENTIDAD CONTRATANTE</th>
								<th class="text-center">SIAF</th>
								<th class="text-center">UND EJECUTORA</th>
								<th class="text-center" title="C: Compromiso D:Devengado P:Pagado">FASE</th>
								<th class="text-center">ESTADO</th>
								<th class="text-center">FECHA DE ESTADO</th>
								<th class="text-center">MONTO</th>
								<th class="text-center">ACCION</th>
								<th class="text-center">DOCUMENTO</th>
							</tr>
						</thead>
						<tbody>
						<?php 
							if (isset($_SESSION['orden_compra'])) {
								echo $_SESSION['orden_compra'];}
						?>
						</tbody>
					</table>
				</div>
				<!--LEYENDA DE LA TABLA FASES Y ESTADOS-->
				<div>
					<b>LEYENDA</b>
					<table border="0">
						<tr>
							<td><strong>P:</strong> </td>
							<td> Pendiente</td>&nbsp;
							<td><strong>C:</strong> </td>
							<td> Compromiso</td>
						</tr>
						<tr>
							<td><strong>N:</strong> </td>
							<td> Habilitado</td>&nbsp;
							<td><strong>D: </strong></td>
							<td> Devengado</td>
						</tr>
						<tr>
							<td><strong>A: </strong></td>
							<td> Aprobado</td>&nbsp;
							<td><strong>G:</strong> </td>
							<td> Girado</td>
						</tr>
						<tr>
							<td><strong>T:</strong> </td>
							<td> Transmitido</td>
						</tr>
						<tr>
							<td><strong>R:</strong> </td>
							<td> Rechazado</td>
						</tr>
						<tr>
							<td><strong>F:</strong> </td>
							<td> Falta firma</td>
						</tr>
						<tr>
							<td><strong>V:</strong> </td>
							<td> Verificado</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
	</section>
	<?php 

unset($_SESSION['orden_compra']);
unset($_SESSION['mensaje']);
session_write_close();
?>
	