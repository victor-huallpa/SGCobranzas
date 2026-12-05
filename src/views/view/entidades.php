<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
require_once __DIR__ . "/../../model/Mentidades.php";
$entidadesM = new EntidadesM();
$listaEntidades = $entidadesM->listarEntidades();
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
			<h1 class="text-titles"><i class="zmdi zmdi-balance zmdi-hc-fw"></i> Administración <small>GESTIÓN DE ENTIDADES</small></h1>
			</div>
			<p class="lead">Administre las entidades contratantes y sus jefes de almacén</p>
		</div>

		<!-- Panel listado de entidades -->
		<div class="container-fluid">
			<div class="panel panel-danger">
				<div class="panel-heading">
					<h3 class="panel-title"><i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; LISTA DE ENTIDADES</h3>
				</div>
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-hover text-center" id="listaEntidades">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">Entidad</th>
									<th class="text-center">Unidad Ejecutora</th>
									<th class="text-center">RUC</th>
									<th class="text-center">Dirección</th>
									<th class="text-center">Jefe de Almacén</th>
									<th class="text-center">Celular Almacén</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<?php if ($listaEntidades): ?>
									<?php $i = 1; foreach ($listaEntidades as $ent): ?>
										<tr>
											<td><?php echo $i++; ?></td>
											<td><?php echo htmlspecialchars($ent['Entidad']); ?></td>
											<td><?php echo htmlspecialchars($ent['UnidadEjecutora']); ?></td>
											<td><?php echo htmlspecialchars($ent['RUC']); ?></td>
											<td><?php echo htmlspecialchars($ent['Direccion']); ?></td>
											<td><?php echo htmlspecialchars($ent['JA_Nombre'] . ' ' . $ent['JA_Apellido']); ?></td>
											<td><?php echo htmlspecialchars($ent['JA_Celular']); ?></td>
											<td>
												<button type="button" class="btn btn-success btn-raised btn-xs" title="Actualizar" 
														onclick="cargarEditarEntidad(<?php echo htmlspecialchars(json_encode($ent)); ?>)">
													<i class="zmdi zmdi-refresh"></i>
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="8">No hay entidades registradas.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
					<div class="text-right" style="margin-top: 20px;">
						<button type="button" class="btn btn-danger btn-raised" data-toggle="modal" data-target="#modalEntidad" onclick="resetFormularioEntidad()">
							<i class="zmdi zmdi-plus"></i> &nbsp; Nueva Entidad
						</button>
					</div>
				</div>
			</div>	
		</div>
	</section>

	<!-- VENTANA EMERGENTE (MODAL) PARA REGISTRAR / ACTUALIZAR ENTIDAD -->
	<div class="modal fade" id="modalEntidad" tabindex="-1" aria-labelledby="modalEntidadLabel" aria-hidden="true">		
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="panel panel-danger">
					<div class="panel-heading">
						<h3 class="panel-title" id="tituloModalEntidad"><i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ENTIDAD</h3>
					</div>
					<div class="panel-body">
						<form action="../src/controller/Cregsitrar_entidad.php" method="POST" id="formEntidad">
							<input type="hidden" name="accion" id="inputAccionEntidad" value="registrar">
							<input type="hidden" name="idEntidad" id="inputIdEntidad" value="">
							<input type="hidden" name="idJefeAlmacen" id="inputIdJefeAlmacen" value="">
							<fieldset>
								<legend><i class="zmdi zmdi-labels"></i> &nbsp; Complete los Datos</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-8">
											<div class="form-group label-floating">
												<label class="control-label">Nombre Entidad</label>
												<input class="form-control" type="text" name="nombreE" id="inputNombreE" required maxlength="60">
											</div>
										</div>
										<div class="col-xs-12 col-sm-4">
											<div class="form-group label-floating">
												<label class="control-label">Unidad Ejecutora</label>
												<input class="form-control" type="number" name="unidadEje" id="inputUnidadEje" required min="1" max="999999">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">RUC</label>
												<input class="form-control" type="number" name="rucE" id="inputRucE" required min="10000000000" max="99999999999">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Dirección</label>
												<input class="form-control" type="text" name="direccion" id="inputDireccionEntidad" required maxlength="30">
											</div>
										</div>
										<div id="seccionJefeAlmacen">
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">Nombres Jefe de Almacén</label>
													<input class="form-control" type="text" name="nombreJA" id="inputNombreJA" maxlength="30">
												</div>
											</div>
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">Apellidos Jefe de Almacén</label>
													<input class="form-control" type="text" name="apellidoJA" id="inputApellidoJA" maxlength="30">
												</div>
											</div>
											<div class="col-xs-12 col-sm-6">
												<div class="form-group label-floating">
													<label class="control-label">Celular Jefe de Almacén</label>
													<input class="form-control" type="number" name="celular" id="inputCelularJA" min="100000000" max="999999999">
												</div>
											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<p class="text-center" style="margin-top: 20px;">
								<button type="submit" class="btn btn-danger btn-raised btn-sm" id="btnSubmitModalEntidad"><i class="zmdi zmdi-floppy"></i> AGREGAR NUEVA ENTIDAD</button>
							</p>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
	function resetFormularioEntidad() {
		document.getElementById('formEntidad').action = '../src/controller/Cregsitrar_entidad.php';
		document.getElementById('formEntidad').reset();
		document.getElementById('inputAccionEntidad').value = 'registrar';
		document.getElementById('inputIdEntidad').value = '';
		document.getElementById('inputIdJefeAlmacen').value = '';
		document.getElementById('tituloModalEntidad').innerHTML = '<i class="zmdi zmdi-plus"></i> &nbsp; NUEVA ENTIDAD';
		document.getElementById('btnSubmitModalEntidad').innerHTML = '<i class="zmdi zmdi-floppy"></i> AGREGAR NUEVA ENTIDAD';
	}

	function cargarEditarEntidad(ent) {
		document.getElementById('formEntidad').action = '../src/controller/Centidades.php';
		document.getElementById('inputAccionEntidad').value = 'actualizar';
		document.getElementById('inputIdEntidad').value = ent.idEntidad;
		document.getElementById('inputIdJefeAlmacen').value = ent.IdJefeAlmacen;
		document.getElementById('inputNombreE').value = ent.Entidad;
		document.getElementById('inputUnidadEje').value = ent.UnidadEjecutora;
		document.getElementById('inputRucE').value = ent.RUC;
		document.getElementById('inputDireccionEntidad').value = ent.Direccion;
		document.getElementById('inputNombreJA').value = ent.JA_Nombre || '';
		document.getElementById('inputApellidoJA').value = ent.JA_Apellido || '';
		document.getElementById('inputCelularJA').value = ent.JA_Celular || '';
		document.getElementById('tituloModalEntidad').innerHTML = '<i class="zmdi zmdi-edit"></i> &nbsp; ACTUALIZAR ENTIDAD';
		document.getElementById('btnSubmitModalEntidad').innerHTML = '<i class="zmdi zmdi-floppy"></i> ACTUALIZAR ENTIDAD';
		
		$('#modalEntidad').modal('show');
	}
	</script>
<?php 
session_write_close();
?>
