<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
}
if (empty($_SESSION['mostrar_r']) && $_SESSION['mostrar_r'] != 'mostrar_r')
{
	header('location: ../src/controller/Cregistrar_oc.php');
}else{
	unset($_SESSION['mostrar_r']);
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
		
		<!-- Panel nueva OC -->
		<div class="container-fluid">
			<div class="panel panel-danger">
				<div class="panel-heading">
					<h3 class="panel-title"><i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ORDEN DE COMPRA</h3>
				</div>
				<div class="panel-body">
					<form action="../src/controller/Cregistrar_oc.php" method="POST" enctype="multipart/form-data" accept="application/pdf">
						<!-- DATOS ORDEN DE COMPRA-->
						<fieldset>
							<legend><i class="zmdi zmdi-library"></i> &nbsp; Información básica</legend>
							<div class="container-fluid">
								<div class="row">
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Numero de Orden de Compra <?php echo $_SESSION['vacio']['numeroOC']?htmlspecialchars($_SESSION['vacio']['numeroOC']):''?></label>
											<input class="form-control" type="number" name="numeroOC" required min="1" max="99999999" value="<?php echo isset($_SESSION['llenos']['numeroOC']) ? $_SESSION['llenos']['numeroOC'] : ''; ?>">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Monto Adeudado <?php echo $_SESSION['vacio']['montoA']?htmlspecialchars($_SESSION['vacio']['montoA']):''?></label>
											<input class="form-control" pattern="[0-9,.]*" type="text" name="montoA" required min="1" max="999999999" value="<?php echo isset($_SESSION['llenos']['montoA']) ? $_SESSION['llenos']['montoA'] : ''; ?>">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">EXP SIAF <?php echo $_SESSION['vacio']['expeS']?htmlspecialchars($_SESSION['vacio']['expeS']):''?></label>
											<input class="form-control" type="text" name="expeS" required min="1" max="999999" value="<?php echo isset($_SESSION['llenos']['expeS']) ? $_SESSION['llenos']['expeS'] : ''; ?>">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">N° Guia de Remision <?php echo $_SESSION['vacio']['numeroG']?htmlspecialchars($_SESSION['vacio']['numeroG']):''?></label>
											<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9-\- ]{1,30}" class="form-control" type="text" name="numeroG" maxlength="30" value="<?php echo isset($_SESSION['llenos']['numeroG']) ? $_SESSION['llenos']['numeroG'] : ''; ?>">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">N° Factura Electronica  <?php echo $_SESSION['vacio']['numeroF']?htmlspecialchars($_SESSION['vacio']['numeroF']):''?></label>
											<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9-\- ]{1,30}" class="form-control" type="text" name="numeroF" maxlength="30" value="<?php echo isset($_SESSION['llenos']['numeroF']) ? $_SESSION['llenos']['numeroF'] : ''; ?>">
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Seleccione Fase</label>
											<select name="fase" class="form-control">
												<option value=""></option>
												<option value="COMPROMISO" <?php echo (isset($_SESSION['llenos']['fase']) && $_SESSION['llenos']['fase'] == 'COMPROMISO') ? 'selected' : ''; ?>>COMPROMISO</option>
												<option value="DEVENGADO" <?php echo (isset($_SESSION['llenos']['fase']) && $_SESSION['llenos']['fase'] == 'DEVENGADO') ? 'selected' : ''; ?>>DEVENGADO</option>
												<option value="GIRADO" <?php echo (isset($_SESSION['llenos']['fase']) && $_SESSION['llenos']['fase'] == 'GIRADO') ? 'selected' : ''; ?>>GIRADO</option>
												<option value="PAGADO" <?php echo (isset($_SESSION['llenos']['fase']) && $_SESSION['llenos']['fase'] == 'PAGADO') ? 'selected' : ''; ?>>PAGADO</option>
											</select>
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Seleccione Estados</label>
											<select name="estado" class="form-control">
												<option value=""></option>
												<option value="P" <?php echo (isset($_SESSION['llenos']['estado']) && $_SESSION['llenos']['estado'] == 'P') ? 'selected' : ''; ?>>P - PENDIENTE</option>
												<option value="N" <?php echo (isset($_SESSION['llenos']['estado']) && $_SESSION['llenos']['estado'] == 'N') ? 'selected' : ''; ?>>N - HABILITADO PARA TRANSMISION</option>
												<option value="T" <?php echo (isset($_SESSION['llenos']['estado']) && $_SESSION['llenos']['estado'] == 'T') ? 'selected' : ''; ?>>T - TRANSMITIDO</option>
												<option value="A" <?php echo (isset($_SESSION['llenos']['estado']) && $_SESSION['llenos']['estado'] == 'A') ? 'selected' : ''; ?>>A - APROBADO</option>
												<option value="R" <?php echo (isset($_SESSION['llenos']['estado']) && $_SESSION['llenos']['estado'] == 'R') ? 'selected' : ''; ?>>R - RECHAZADO</option>
											</select>
										</div>
									</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Seleccione Proveedor</label>
											<select name="proveedor" class="form-control">
												<option value=""></option>
													<!-- proveedores aqui -->
											<?php foreach ($_SESSION['nombre']['proveedor'] as $empresa): ?>
												<option value="<?php echo htmlspecialchars($empresa); ?>" <?php echo (isset($_SESSION['llenos']['proveedor']) && $_SESSION['llenos']['proveedor'] == $empresa) ? 'selected' : ''; ?>><?php echo htmlspecialchars($empresa); ?></option>
											<?php endforeach; ?>
											</select>
										</div>
									</div>
									
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label>Fecha de Internado</label>
											<input  class="form-control" type="date" name="fechaI" required="" value="<?php echo isset($_SESSION['llenos']['fechaI']) ? $_SESSION['llenos']['fechaI'] : ''; ?>">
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
								<!-- entidades aqui -->
											<?php foreach ($_SESSION['nombre']['entidad'] as $entidad): ?>
												<option value="<?php echo htmlspecialchars($entidad); ?>" <?php echo (isset($_SESSION['llenos']['entidad']) && $_SESSION['llenos']['entidad'] == $entidad) ? 'selected' : ''; ?>><?php echo htmlspecialchars($entidad); ?></option>
											<?php endforeach; ?>
											</select>
										</div>
									</div>
									<div class="col-xs-12">
										<button type="button" class="btn btn-danger btn-raised " data-toggle="modal" data-target="#exampleModal">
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
											<textarea name="observacionOC" class="form-control" rows="3"><?php echo isset($_SESSION['llenos']['observacionOC']) ? $_SESSION['llenos']['observacionOC'] : ''; ?></textarea>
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
							<button type="submit" class="btn btn-danger btn-raised btn-sm"><i class="zmdi zmdi-floppy"></i> Guardar</button>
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
				<div class="panel panel-danger">
					<div class="panel-heading">
						<h3 class="panel-title"><i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ENTIDAD</h3>
					</div>
					<div class="panel-body">
						<form action="../src/controller/Cregsitrar_entidad.php" method="post">
							<!-- DATOS ENTIDAD-->
							<fieldset>
								<legend><i class="zmdi zmdi-labels"></i> &nbsp; Complete los Datos</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-8">
											<div class="form-group label-floating">
												<label class="control-label">Nombre Entidad  <?php echo htmlspecialchars(isset($_SESSION['llenose']['nombreE'])?$_SESSION['vacioe']['nombreE']:'');?></label>
												<div class="form-group label-floating">
													<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9-\°.,: ]{1,60}" class="form-control" type="text" name="nombreE" maxlength="60" value="<?php echo htmlspecialchars(isset($_SESSION['llenose']['nombreE'])?$_SESSION['llenose']['nombreE']:'');?>">
												</div>
											</div>
										</div>
										<div class="col-xs-12 col-sm-4">
											<div class="form-group label-floating">
												<label class="control-label">Unidad Ejecutora  <?php echo htmlspecialchars(isset($_SESSION['llenose']['unidadEje'])?$_SESSION['vacioe']['unidadEje']:'');?></label>
												<input class="form-control" type="number" name="unidadEje" required min="1" max="999999" value="<?php echo isset($_SESSION['llenose']['unidadEje']) ? $_SESSION['llenose']['unidadEje'] : ''; ?>">
											</div>
										</div>

										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">RUC  <?php echo htmlspecialchars(isset($_SESSION['llenose']['rucE'])?$_SESSION['vacioe']['rucE']:'');?></label>
												<div class="form-group label-floating">
													<input class="form-control" type="number" name="rucE" min="10000000000" max="99999999999" required value="<?php echo htmlspecialchars(isset($_SESSION['llenose']['rucE'])?$_SESSION['llenose']['rucE']:'');?>">
												</div>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Direccion  <?php echo htmlspecialchars(isset($_SESSION['llenose']['direccion'])?$_SESSION['vacioe']['direccion']:'');?></label>
												<div class="form-group label-floating">
													<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ-9\°.,-:; ]{1,30}" class="form-control" type="text" name="direccion" maxlength="30" value="<?php echo htmlspecialchars(isset($_SESSION['llenose']['direccion'])?$_SESSION['llenose']['direccion']:'');?>">
												</div>
											</div>
										</div>
										
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Nombres Jefe de Almacen  <?php echo htmlspecialchars(isset($_SESSION['llenose']['nombreJA'])?$_SESSION['vacioe']['nombreJA']:'');?></label>
												<div class="form-group label-floating">
													<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="nombreJA" maxlength="30" value="<?php echo htmlspecialchars(isset($_SESSION['llenose']['nombreJA'])?$_SESSION['llenose']['nombreJA']:'');?>">
												</div>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Apellidos Jefe de Almacen  <?php echo htmlspecialchars(isset($_SESSION['llenose']['apellidoJA'])?$_SESSION['vacioe']['apellidoJA']:'');?></label>
												<div class="form-group label-floating">
													<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="apellidoJA" maxlength="30" value="<?php echo htmlspecialchars(isset($_SESSION['llenose']['apellidoJA'])?$_SESSION['llenose']['apellidoJA']:'');?>">
												</div>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Celular Jefe de Almacen <?php echo htmlspecialchars(isset($_SESSION['llenose']['celular'])?$_SESSION['vacioe']['celular']:'');?></label>
												<div class="form-group label-floating">
													<input class="form-control" type="number" name="celular" min="100000000" max="999999999" value="<?php echo htmlspecialchars(isset($_SESSION['llenose']['celular'])?$_SESSION['llenose']['celular']:'');?>">
												</div>
											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<p class="text-center" style="margin-top: 20px;">
								<button type="submit" class="btn btn-danger btn-raised btn-sm"><i class="zmdi zmdi-floppy"></i> AGREGAR NUEVA ENTIDAD</button>
							</p>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php 
unset($_SESSION['llenos']);
unset($_SESSION['vacio']);
unset($_SESSION['mensaje']);
session_write_close();
?>

