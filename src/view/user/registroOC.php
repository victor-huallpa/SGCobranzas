
<?php include_once '../layouts/header.php'; 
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
		
		<!-- Content page -->
		<div class="container-fluid">
			<div class="page-header">
			<h1 class="text-titles"><i class="zmdi zmdi-book zmdi-hc-fw"></i> Administración <small>NUEVA ORDEN DE COMPRA</small></h1>
			</div>
			<p class="lead">Ingrese aqui la nueva orden de compra</p>
		</div>
		
		<!-- Panel nueva OC -->
		<div class="container-fluid">
			<div class="panel panel-info">
				<div class="panel-heading">
					<h3 class="panel-title"><i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ORDEN DE COMPRA</h3>
				</div>
				<div class="panel-body">
					<form action="" method="post"></form>
					<form action="../../controller/registroOCController.php" method="POST">
						<!-- DATOS ORDEN DE COMPRA-->
						<fieldset>
							<legend><i class="zmdi zmdi-library"></i> &nbsp; Información básica</legend>
							<div class="container-fluid">
								<div class="row">
									<div class="col-xs-12 col-sm-6">
								    	<div class="form-group label-floating">
											<label class="control-label">Numero de Orden de Compra</label>
											<input class="form-control" type="number" name="numeroOC" required min="1" max="999999">
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
								    	<div class="form-group label-floating">
											<label>Fecha de Internado</label>
											<input  class="form-control" type="date" name="fechaint" required>
										</div>
				    				</div>
				    				<div class="col-xs-12 col-sm-6">
								    	<div class="form-group label-floating">
											<label class="control-label">Monto Adeudado</label>
											<input class="form-control" type="number" name="monto" required min="1" max="999999">
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
								    	<div class="form-group label-floating">
											<label class="control-label">Unidad Ejecutora</label>
											<input class="form-control" type="number" name="UnidadEjecutora" required min="1" max="999999">
										</div>
				    				</div>
				    				<div class="col-xs-12 col-sm-6">
								    	<div class="form-group label-floating">
											<label class="control-label">EXP SIAF</label>
											<input class="form-control" type="text" name="siaf" required min="1" max="999999">
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
								    	<div class="form-group label-floating">
											<label class="control-label">N° Guia de Remision</label>
											<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="gremision" maxlength="30">
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
								    	<div class="form-group label-floating">
											<label class="control-label">N° Factura Electronica</label>
											<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="factura" maxlength="30">
										</div>
				    				</div>
				    				<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Fase</label>
											<select name="fase" class="form-control">
												<option value="proveedor">COMPROMISO</option>
												<option value="proveedor">DEVENGADO</option>
												<option value="proveedor">GIRADO</option>
											</select>
										</div>
				    				</div>
				    				<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Estados</label>
											<select name="estado" class="form-control">
												<option value="proveedor">P - PENDIENTE</option>
												<option value="proveedor">N - HABILITADO PARA TRANSMISION</option>
												<option value="proveedor">T - TRANSMITIDO</option>
												<option value="proveedor">A - APROBADO</option>
												<option value="proveedor">R - RECHAZADO</option>
											</select>
										</div>
				    				</div>
								</div>
							</div>
						</fieldset>
						<br>
						<!-- DATOS ENTIDAD-->
						<!-- <fieldset>
							<legend><i class="zmdi zmdi-labels"></i> &nbsp; Datos de Entidad</legend>
							<div class="container-fluid">
								<div class="row">
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Nombre Entidad</label>
											<div class="form-group label-floating">
												<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="entidad" maxlength="30">
											</div>
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">RUC</label>
											<div class="form-group label-floating">
												<input class="form-control" type="number" name="ruc" max="11" required>
											</div>
										</div>
				    				</div>
				    				<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Direccion</label>
											<div class="form-group label-floating">
												<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="direccionentidad" maxlength="30">
											</div>
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Nombres y Apellidos Jefe de Almacen</label>
											<div class="form-group label-floating">
												<input pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,30}" class="form-control" type="text" name="nombreJA" maxlength="30">
											</div>
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Celular Jefe de Almacen</label>
											<div class="form-group label-floating">
												<input class="form-control" type="number" name="celularJE" min="1" max="9">
											</div>
										</div>
				    				</div>
								</div>
							</div>
						</fieldset> -->
						<!-- DATOS PROVEEDOR-->
						<!-- <fieldset>
							<legend><i class="zmdi zmdi-labels"></i> &nbsp; Proveedor</legend>
							<div class="container-fluid">
								<div class="row">
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Empresa</label>
											<select name="categoria-reg" class="form-control">
									        	<option value="empresa1">Grupo Perusis S.A.C. </option>
												<option value="empresa2">Mi panel S.A.C. </option>
									        	<option value="empresa3">Open Store S.A.C. </option>
									        </select>
										</div>
				    				</div>
									<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">RUC</label>
											<select name="rucproveedor" class="form-control">
									        	<option value="ruc1">20448111971</option>
												<option value="ruc2">20542753316</option>
									        	<option value="ruc3">20605963928</option>
									        </select>
										</div>
				    				</div>
				    				<div class="col-xs-12 col-sm-6">
										<div class="form-group label-floating">
											<label class="control-label">Direccion</label>
											<select name="proveedor-reg" class="form-control">
									        	<option value="direccion1">Jr. Moquegua N° 190 </option>
												<option value="direccion2">Jr. Moquegua N° 180 </option>
												<option value="direccion3">Jr. Arequipa N° 863 </option>
									        </select>
										</div>
				    				</div>
								</div>
							</div>
						</fieldset>
						<br>
						<br> -->
						<!-- OBSERVACIONES-->
						<!-- <fieldset>
							<legend><i class="zmdi zmdi-assignment-o"></i> &nbsp; Observaciones de la Orden de Compra</legend>
							<div class="container-fluid">
								<div class="row">
									<div class="col-xs-12">
										<div class="form-group label-floating">
											<label class="control-label">Resumen</label>
											<textarea name="resumen-reg" class="form-control" rows="3"></textarea>
										</div>
									</div>
								</div>
							</div>
						</fieldset>
						<br> -->
						<!-- SUBIR ARCHIVO-->
						<!-- <fieldset>
							<legend><i class="zmdi zmdi-attachment-alt"></i> &nbsp; Archivo Ordenes Compras</legend>
							<div class="col-xs-12">
								<div class="form-group">
									<span class="control-label">PDF</span>
									<input type="file" name="pdf-reg" accept=".pdf">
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
						</fieldset> -->
						<p class="text-center" style="margin-top: 20px;">
					    	<button type="submit" class="btn btn-info btn-raised btn-sm"><i class="zmdi zmdi-floppy"></i> Guardar</button>
					    </p>
					</form>
				</div>
			</div>
		</div>

	</section>

<?php include_once '../layouts/footer.php'; ?>