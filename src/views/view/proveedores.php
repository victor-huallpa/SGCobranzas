<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
require_once __DIR__ . "/../../model/Mproveedores.php";
$proveedoresM = new ProveedoresM();
$listaProveedores = $proveedoresM->listarProveedores();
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
			<h1 class="text-titles"><i class="zmdi zmdi-truck zmdi-hc-fw"></i> Administración <small>GESTIÓN DE PROVEEDORES</small></h1>
			</div>
			<p class="lead">Administre las empresas proveedoras registradas en el sistema</p>
		</div>

		<!-- Panel listado de proveedores -->
		<div class="container-fluid">
			<div class="panel panel-danger">
				<div class="panel-heading">
					<h3 class="panel-title"><i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; LISTA DE PROVEEDORES</h3>
				</div>
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-hover text-center" id="listaProveedores">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">Empresa</th>
									<th class="text-center">RUC</th>
									<th class="text-center">Dirección</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<?php if ($listaProveedores): ?>
									<?php $i = 1; foreach ($listaProveedores as $prov): ?>
										<tr>
											<td><?php echo $i++; ?></td>
											<td><?php echo htmlspecialchars($prov['Empresa']); ?></td>
											<td><?php echo htmlspecialchars($prov['RUC']); ?></td>
											<td><?php echo htmlspecialchars($prov['Direccion']); ?></td>
											<td>
												<button type="button" class="btn btn-success btn-raised btn-xs" title="Actualizar" 
														onclick="cargarEditarProv(<?php echo htmlspecialchars(json_encode($prov)); ?>)">
													<i class="zmdi zmdi-refresh"></i>
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="5">No hay proveedores registrados.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
					<div class="text-right" style="margin-top: 20px;">
						<button type="button" class="btn btn-danger btn-raised" data-toggle="modal" data-target="#modalProveedor" onclick="resetFormularioProv()">
							<i class="zmdi zmdi-plus"></i> &nbsp; Nuevo Proveedor
						</button>
					</div>
				</div>
			</div>	
		</div>
	</section>

	<!-- VENTANA EMERGENTE (MODAL) PARA REGISTRAR / ACTUALIZAR PROVEEDOR -->
	<div class="modal fade" id="modalProveedor" tabindex="-1" aria-labelledby="modalProveedorLabel" aria-hidden="true">		
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="panel panel-danger">
					<div class="panel-heading">
						<h3 class="panel-title" id="tituloModalProv"><i class="zmdi zmdi-truck"></i> &nbsp; NUEVO PROVEEDOR</h3>
					</div>
					<div class="panel-body">
						<form action="../src/controller/Cproveedores.php" method="POST" id="formProveedor">
							<input type="hidden" name="accion" id="inputAccionProv" value="registrar">
							<input type="hidden" name="idProveedor" id="inputIdProveedor" value="">
							<fieldset>
								<legend><i class="zmdi zmdi-labels"></i> &nbsp; Complete los Datos</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Empresa</label>
												<input class="form-control" type="text" name="empresa" id="inputEmpresa" required maxlength="50">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">RUC</label>
												<input class="form-control" type="number" name="ruc" id="inputRuc" required min="10000000000" max="99999999999">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Dirección</label>
												<input class="form-control" type="text" name="direccion" id="inputDireccion" maxlength="100">
											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<p class="text-center" style="margin-top: 20px;">
								<button type="submit" class="btn btn-danger btn-raised btn-sm" id="btnSubmitModalProv"><i class="zmdi zmdi-floppy"></i> AGREGAR PROVEEDOR</button>
							</p>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
	function resetFormularioProv() {
		document.getElementById('formProveedor').reset();
		document.getElementById('inputAccionProv').value = 'registrar';
		document.getElementById('inputIdProveedor').value = '';
		document.getElementById('tituloModalProv').innerHTML = '<i class="zmdi zmdi-truck"></i> &nbsp; NUEVO PROVEEDOR';
		document.getElementById('btnSubmitModalProv').innerHTML = '<i class="zmdi zmdi-floppy"></i> AGREGAR PROVEEDOR';
	}

	function cargarEditarProv(prov) {
		document.getElementById('inputAccionProv').value = 'actualizar';
		document.getElementById('inputIdProveedor').value = prov.IdProveedor;
		document.getElementById('inputEmpresa').value = prov.Empresa;
		document.getElementById('inputRuc').value = prov.RUC;
		document.getElementById('inputDireccion').value = prov.Direccion;
		document.getElementById('tituloModalProv').innerHTML = '<i class="zmdi zmdi-edit"></i> &nbsp; ACTUALIZAR PROVEEDOR';
		document.getElementById('btnSubmitModalProv').innerHTML = '<i class="zmdi zmdi-floppy"></i> ACTUALIZAR PROVEEDOR';
		
		$('#modalProveedor').modal('show');
	}
	</script>
<?php 
session_write_close();
?>
