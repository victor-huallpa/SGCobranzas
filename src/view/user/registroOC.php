<?php
session_start();
include_once "../layouts/header.php";
//inisiar session validar
if(empty($_SESSION['usuarioL'])){
    $_SESSION['validar'] = 'logion';
    header('location: ../../controller/cotrollerSession.php');
	exit();
}
if($_SESSION['mostrarD'] ==='mostrarD' && isset($_SESSION['mostrarD'])){
	unset($_SESSION['mostarD']);
}else{
	$_SESSION['mostrarD'] = 'mostrarD';
	header('location: ../../controller/registroOCController.php');
}
if(isset($_SESSION['crearOC'])){
    echo $_SESSION['crearOC'];
    // session_destroy();
    unset($_SESSION['crearOC']);
}
if(isset($_SESSION['crearE'])){//mensaje
    echo $_SESSION['crearE'];
    unset($_SESSION['crearE']);
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion'])) {
    if( $_GET['accion'] === 'proveedorS'){
        header('Location: registrarProveedorV.php');
        exit();
    }elseif( $_GET['accion'] === 'entidadS'){
        header('Location: registrarEntidadV.php');
        exit();
    }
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
					<!-- <li>
						<a href="search.html" class="btn-search">
							<i class="zmdi zmdi-search"></i>
						</a>
					</li> -->
				</ul>
			</nav>
			
			<!-- Content page -->
			<div class="container-fluid">
				<div class="page-header">
				<h1 class="text-titles"><i class="zmdi zmdi-book zmdi-hc-fw"></i> Administración <small>NUEVA ORDEN DE COMPRA</small></h1>
				</div>
				<p class="lead">Ingrese aqui la nueva orden de compra</p>
			</div>
			
			<!-- Panel nueva OC -->registroOCController
			<div class="container-fluid">
				<div class="panel panel-success">
					<div class="panel-heading">
						<h3 class="panel-title"><i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ORDEN DE COMPRA</h3>
					</div>
					<div class="panel-body">
						<form action="../../controller/registroOCController.php" method="POST" enctype="multipart/form-data" accept="application/pdf">
							<!-- DATOS ORDEN DE COMPRA-->
							<fieldset>
								<legend><i class="zmdi zmdi-library"></i> &nbsp; Información básica</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Numero de Orden de Compra</label>
												<input class="form-control" type="number" name="numeroOC" required min="1" max="999999" value="<?php echo isset($_SESSION['datosOC']['numeroOC']) ? $_SESSION['datosOC']['numeroOC'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Monto Adeudado</label>
												<input class="form-control" type="text" name="montoA" required min="1" max="999999" value="<?php echo isset($_SESSION['datosOC']['montoA']) ? $_SESSION['datosOC']['montoA'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Unidad Ejecutora</label>
												<input class="form-control" type="number" name="unidadEje" required min="1" max="999999" value="<?php echo isset($_SESSION['datosOC']['unidadEje']) ? $_SESSION['datosOC']['unidadEje'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">EXP SIAF</label>
												<input class="form-control" type="text" name="expeS" required min="1" max="999999" value="<?php echo isset($_SESSION['datosOC']['expeS']) ? $_SESSION['datosOC']['expeS'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">N° Guia de Remision</label>
												<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9-\- ]{1,30}" class="form-control" type="text" name="numeroG" maxlength="30" value="<?php echo isset($_SESSION['datosOC']['numeroG']) ? $_SESSION['datosOC']['numeroG'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">N° Factura Electronica</label>
												<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9-\- ]{1,30}" class="form-control" type="text" name="numeroF" maxlength="30" value="<?php echo isset($_SESSION['datosOC']['numeroF']) ? $_SESSION['datosOC']['numeroF'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Sleccione Fase</label>
												<select name="fase" class="form-control">
													<option value=""></option>
													<option value="COMPROMISO" <?php echo (isset($_SESSION['datosOC']['fase']) && $_SESSION['datosOC']['fase'] == 'COMPROMISO') ? 'selected' : ''; ?>>COMPROMISO</option>
													<option value="DEVENGADO" <?php echo (isset($_SESSION['datosOC']['fase']) && $_SESSION['datosOC']['fase'] == 'DEVENGADO') ? 'selected' : ''; ?>>DEVENGADO</option>
													<option value="GIRADO" <?php echo (isset($_SESSION['datosOC']['fase']) && $_SESSION['datosOC']['fase'] == 'GIRADO') ? 'selected' : ''; ?>>GIRADO</option>
													<option value="PAGADO" <?php echo (isset($_SESSION['datosOC']['fase']) && $_SESSION['datosOC']['fase'] == 'PAGADO') ? 'selected' : ''; ?>>PAGADO</option>
												</select>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Sleccione Estados</label>
												<select name="estado" class="form-control">
													<option value=""></option>
													<option value="P" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'P') ? 'selected' : ''; ?>>P - PENDIENTE</option>
													<option value="N" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'N') ? 'selected' : ''; ?>>N - HABILITADO PARA TRANSMISION</option>
													<option value="T" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'T') ? 'selected' : ''; ?>>T - TRANSMITIDO</option>
													<option value="A" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'A') ? 'selected' : ''; ?>>A - APROBADO</option>
													<option value="R" <?php echo (isset($_SESSION['datosOC']['estado']) && $_SESSION['datosOC']['estado'] == 'R') ? 'selected' : ''; ?>>R - RECHAZADO</option>
												</select>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label>Fecha de Internado</label>
												<input  class="form-control" type="date" name="fechaI" required="" value="<?php echo isset($_SESSION['datosOC']['fechaI']) ? $_SESSION['datosOC']['fechaI'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label>Fecha de Vencimiento</label>
												<input  class="form-control" type="date" name="fechaV" required="" value="<?php echo isset($_SESSION['datosOC']['fechaV']) ? $_SESSION['datosOC']['fechaV'] : ''; ?>">
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Seleccione Proveedor</label>
												<select name="proveedor" class="form-control">
													<option value=""></option>
												<?php foreach ($_SESSION['empresas'] as $empresa): ?>
													<option value="<?php echo htmlspecialchars($empresa); ?>" <?php echo (isset($_SESSION['datosOC']['proveedor']) && $_SESSION['datosOC']['proveedor'] == $empresa) ? 'selected' : ''; ?>><?php echo htmlspecialchars($empresa); ?></option>
												<?php endforeach; ?>
												</select>
											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<br>
							<!-- DATOS ENTIDAD-->
							<fieldset>
								<legend><i class="zmdi zmdi-labels"></i> &nbsp; Elija la Entidad</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Sleccione Entidad</label>
												<select name="entidad" class="form-control">
													<option value=""></option>
												<?php foreach ($_SESSION['entidades'] as $entidad): ?>
													<option value="<?php echo htmlspecialchars($entidad); ?>" <?php echo (isset($_SESSION['datosOC']['entidad']) && $_SESSION['datosOC']['entidad'] == $entidad) ? 'selected' : ''; ?>><?php echo htmlspecialchars($entidad); ?></option>
												<?php endforeach; ?>
												</select>
											</div>
										</div>
										<div class="col-xs-12">
											<button type="button" class="btn btn-success btn-raised " data-toggle="modal" data-target="#exampleModal">
												<i class="zmdi zmdi-floppy"></i> 
												Agregar
											</button>
										</div>
									</div>
								</div>
							</fieldset>
							<br>
							<!-- OBSERVACIONES-->
							<fieldset>
								<legend><i class="zmdi zmdi-assignment-o"></i> &nbsp; Observaciones de la Orden de Compra</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Observaciones</label>
												<textarea name="observacionOC" class="form-control" rows="3"><?php echo isset($_SESSION['datosOC']['observacionOC']) ? $_SESSION['datosOC']['observacionOC'] : ''; ?></textarea>
											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<br>
							<!-- SUBIR ARCHIVO-->
							<fieldset>
								<legend><i class="zmdi zmdi-attachment-alt"></i> &nbsp; Subir Archivo Orden de Compra</legend>
								<div class="col-xs-12">
									<div class="form-group">
										<span class="control-label">PDF</span>
										<input type="file" name="OCpdf" accept=".pdf">
										<div class="input-group">
											<input type="text" readonly="" class="form-control" placeholder="Elija el PDF...">
											<span class="input-group-btn input-group-sm">
												<button type="button" class="btn btn-fab btn-fab-mini">
													<i class="zmdi zmdi-attachment-alt"></i>
												</button>
											</span>
										</div>
										<span><small>Tamaño máximo de los archivos adjuntos 5MB. Tipos de archivos permitidos: documentos PDF</small></span>
									</div>
								</div>
							</fieldset>
							<p class="text-center" style="margin-top: 20px;">
								<button type="submit" class="btn btn-success btn-raised btn-sm"><i class="zmdi zmdi-floppy"></i> Guardar</button>
							</p>
						</form>
					</div>
				</div>
			</div>
		</section>


		<!--VENTANA EMERGENTE-->
		<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">		
			<!-- Panel nueva entidad -->
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="panel panel-success">
						<div class="panel-heading">
							<h3 class="panel-title"><i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ENTIDAD</h3>
						</div>
						<div class="panel-body">
							<form action="../../controller/regsitrarEController.php" method="post">
								<!-- DATOS ENTIDAD-->
								<fieldset>
									<legend><i class="zmdi zmdi-labels"></i> &nbsp; Complete los Datos</legend>
									<div class="container-fluid">
										<div class="row">
											<div class="col-xs-12">
												<div class="form-group label-floating">
													<label class="control-label">Nombre Entidad</label>
													<div class="form-group label-floating">
														<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9-\°.,: ]{1,60}" class="form-control" type="text" name="nombreE" maxlength="60" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['nombreE'])?$_SESSION['datosE']['nombreE']:'');?>">
													</div>
												</div>
											</div>
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">RUC</label>
													<div class="form-group label-floating">
														<input class="form-control" type="number" name="rucE" min="10000000000" max="99999999999" required value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['rucE'])?$_SESSION['datosE']['rucE']:'');?>">
													</div>
												</div>
											</div>
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">Direccion</label>
													<div class="form-group label-floating">
														<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9\°.,-:; ]{1,30}" class="form-control" type="text" name="direccion" maxlength="30" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['direccion'])?$_SESSION['datosE']['direccion']:'');?>">
													</div>
												</div>
											</div>
											
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">Nombres Jefe de Almacen</label>
													<div class="form-group label-floating">
														<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="nombreJA" maxlength="30" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['nombreJA'])?$_SESSION['datosE']['nombreJA']:'');?>">
													</div>
												</div>
											</div>
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">Apellidos Jefe de Almacen</label>
													<div class="form-group label-floating">
														<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="apellidoJA" maxlength="30" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['apellidoJA'])?$_SESSION['datosE']['apellidoJA']:'');?>">
													</div>
												</div>
											</div>
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">Celular Jefe de Almacen</label>
													<div class="form-group label-floating">
														<input class="form-control" type="number" name="celular" min="100000000" max="999999999" value="<?php echo htmlspecialchars(isset($_SESSION['datosE']['celular'])?$_SESSION['datosE']['celular']:'');?>">
													</div>
												</div>
											</div>
										</div>
									</div>
								</fieldset>
								<p class="text-center" style="margin-top: 20px;">
									<button type="submit" class="btn btn-success btn-raised btn-sm"><i class="zmdi zmdi-floppy"></i> AGREGAR NUEVA ENTIDAD</button>
								</p>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php include_once '../layouts/footer.php'; ?>
