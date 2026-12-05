<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
require_once __DIR__ . "/../../model/Mmodificar.php";
$modificarM = new ModificarM();
$listaOC = $modificarM->seleccion_oc();
$listaEntidades = $modificarM->listarEntidades();
$listaProveedores = $modificarM->listarProveedores();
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
			<h1 class="text-titles"><i class="zmdi zmdi-case zmdi-hc-fw"></i> Administración <small>ÓRDENES DE COMPRA</small></h1>
			</div>
			<p class="lead">Visualice, agregue y gestione las órdenes de compra registradas</p>
		</div>

		<!-- Panel listado de ordenes de compra -->
		<div class="container-fluid">
			<div class="panel panel-danger">
				<div class="panel-heading">
					<h3 class="panel-title"><i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; LISTA GENERAL DE ÓRDENES DE COMPRA</h3>
				</div>
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-hover text-center" id="listaOrdenesC">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">N° OC</th>
									<th class="text-center">Entidad</th>
									<th class="text-center">SIAF</th>
									<th class="text-center">Unidad Ejecutora</th>
									<th class="text-center">Fase</th>
									<th class="text-center">Estado</th>
									<th class="text-center">Monto</th>
									<th class="text-center">Vencimiento</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<?php if ($listaOC): ?>
									<?php $i = 1; foreach ($listaOC as $oc): ?>
										<tr>
											<td><?php echo $i++; ?></td>
											<td><?php echo htmlspecialchars($oc['NumeroOC']); ?></td>
											<td><?php echo htmlspecialchars($oc['Entidad']); ?></td>
											<td><?php echo htmlspecialchars($oc['RegistroSIAF']); ?></td>
											<td><?php echo htmlspecialchars($oc['UnidadEjecutora']); ?></td>
											<td><?php echo htmlspecialchars($oc['Fase']); ?></td>
											<td><?php echo htmlspecialchars($oc['Estado']); ?></td>
											<td>S/ <?php echo number_format($oc['MontoAdeudo'], 2); ?></td>
											<td><?php echo htmlspecialchars($oc['FechaVencimiento']); ?></td>
											<td>
												<button type="button" class="btn btn-success btn-raised btn-xs" title="Actualizar OC" 
														onclick="cargarEditarOC(<?php echo htmlspecialchars(json_encode($oc)); ?>)">
													<i class="zmdi zmdi-refresh"></i>
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="10">No hay órdenes de compra registradas.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
					<div class="text-right" style="margin-top: 20px;">
						<a href="?navegacion=registrar" class="btn btn-danger btn-raised">
							<i class="zmdi zmdi-plus"></i> &nbsp; Nueva Orden de Compra
						</a>
						<a href="?navegacion=modificar" class="btn btn-info btn-raised" style="color:#FFF;">
							<i class="zmdi zmdi-edit"></i> &nbsp; Filtrar / Buscar OC
						</a>
					</div>
				</div>
			</div>	
		</div>
	</section>

	<!-- VENTANA EMERGENTE (MODAL) PARA ACTUALIZAR ORDEN DE COMPRA -->
	<div class="modal fade" id="modalOrdenC" tabindex="-1" aria-labelledby="modalOrdenCLabel" aria-hidden="true">		
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="panel panel-danger">
					<div class="panel-heading">
						<h3 class="panel-title"><i class="zmdi zmdi-edit"></i> &nbsp; ACTUALIZAR ORDEN DE COMPRA (COMPLETO)</h3>
					</div>
					<div class="panel-body">
						<form action="../src/controller/CordenesC.php" method="POST" enctype="multipart/form-data" id="formOrdenC">
							<input type="hidden" name="idOC" id="inputIdOC" value="">
							<fieldset>
								<legend><i class="zmdi zmdi-library"></i> &nbsp; Modifique todos los Datos</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">N° Orden de Compra</label>
												<input class="form-control" type="number" name="numeroOC" id="inputNumeroOC" required min="1" max="99999999">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Monto Adeudado</label>
												<input class="form-control" type="text" name="montoA" id="inputMontoA" required>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">EXP SIAF</label>
												<input class="form-control" type="text" name="registroSIAF" id="inputRegistroSIAF" required>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">N° Guía de Remisión</label>
												<input class="form-control" type="text" name="numeroG" id="inputNumeroG" maxlength="30">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">N° Factura Electrónica</label>
												<input class="form-control" type="text" name="numeroF" id="inputNumeroF" maxlength="30">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Entidad Contratante</label>
												<select name="idEntidad" id="selectIdEntidad" class="form-control" required>
													<option value="" disabled selected>Seleccione Entidad</option>
													<?php foreach ($listaEntidades as $ent): ?>
														<option value="<?php echo $ent['idEntidad']; ?>"><?php echo htmlspecialchars($ent['Entidad']); ?></option>
													<?php endforeach; ?>
												</select>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Proveedor</label>
												<select name="idProveedor" id="selectIdProveedor" class="form-control" required>
													<option value="" disabled selected>Seleccione Proveedor</option>
													<?php foreach ($listaProveedores as $prov): ?>
														<option value="<?php echo $prov['IdProveedor']; ?>"><?php echo htmlspecialchars($prov['Empresa']); ?></option>
													<?php endforeach; ?>
												</select>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Seleccione Fase</label>
												<select name="fase" id="selectFase" class="form-control" required>
													<option value="" disabled selected>Seleccione</option>
													<option value="COMPROMISO">COMPROMISO</option>
													<option value="DEVENGADO">DEVENGADO</option>
													<option value="GIRADO">GIRADO</option>
													<option value="PAGADO">PAGADO</option>
												</select>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Seleccione Estado</label>
												<select name="estado" id="selectEstado" class="form-control" required>
													<option value="" disabled selected>Seleccione</option>
													<option value="P">P - PENDIENTE</option>
													<option value="N">N - HABILITADO PARA TRANSMISION</option>
													<option value="T">T - TRANSMITIDO</option>
													<option value="A">A - APROBADO</option>
													<option value="R">R - RECHAZADO</option>
												</select>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label>Fecha Interna</label>
												<input class="form-control" type="date" name="fechaInterna" id="inputFechaInterna" required>
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label>Fecha de Vencimiento</label>
												<input class="form-control" type="date" name="fechaVencimiento" id="inputFechaVencimiento" required>
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Observaciones</label>
												<textarea name="descripcion" id="inputDescripcion" class="form-control" rows="3"></textarea>
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group">
												<span class="control-label">Actualizar PDF (Opcional)</span>
												<input type="file" name="OCpdf" accept=".pdf">
											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<p class="text-center" style="margin-top: 20px;">
								<button type="submit" class="btn btn-danger btn-raised btn-sm"><i class="zmdi zmdi-floppy"></i> Actualizar Orden de Compra</button>
							</p>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
	function cargarEditarOC(oc) {
		document.getElementById('inputIdOC').value = oc.idOC;
		document.getElementById('inputNumeroOC').value = oc.NumeroOC;
		document.getElementById('inputMontoA').value = oc.MontoAdeudo;
		document.getElementById('inputRegistroSIAF').value = oc.RegistroSIAF;
		document.getElementById('inputNumeroG').value = oc.GuiaRemision || '';
		document.getElementById('inputNumeroF').value = oc.Factura || '';
		document.getElementById('selectIdEntidad').value = oc.idEntidad || '';
		document.getElementById('selectIdProveedor').value = oc.IdProveedor || '';
		document.getElementById('selectFase').value = oc.Fase;
		document.getElementById('selectEstado').value = oc.Estado;
		document.getElementById('inputFechaInterna').value = oc.FechaInterna || '';
		document.getElementById('inputFechaVencimiento').value = oc.FechaVencimiento || '';
		document.getElementById('inputDescripcion').value = oc.Descripcion || '';
		
		$('#modalOrdenC').modal('show');
	}
	</script>
<?php 
session_write_close();
?>
