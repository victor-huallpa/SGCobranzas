<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
require_once __DIR__ . "/../../model/Musuarios.php";
$usuariosM = new UsuariosM();
$listaUsuarios = $usuariosM->listarUsuarios();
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
			<h1 class="text-titles"><i class="zmdi zmdi-accounts zmdi-hc-fw"></i> Administración <small>GESTIÓN DE USUARIOS</small></h1>
			</div>
			<p class="lead">Administre los usuarios del sistema, sus privilegios de acceso y estado</p>
		</div>

		<!-- Panel listado de usuarios -->
		<div class="container-fluid">
			<div class="panel panel-danger">
				<div class="panel-heading">
					<h3 class="panel-title"><i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; LISTA DE USUARIOS</h3>
				</div>
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-hover text-center" id="listaUsuarios">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">Nombre</th>
									<th class="text-center">Apellido</th>
									<th class="text-center">DNI</th>
									<th class="text-center">Celular</th>
									<th class="text-center">Correo</th>
									<th class="text-center">Usuario</th>
									<th class="text-center">Privilegio</th>
									<th class="text-center">Fecha Creación</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<?php if ($listaUsuarios): ?>
									<?php $i = 1; foreach ($listaUsuarios as $user): ?>
										<tr>
											<td><?php echo $i++; ?></td>
											<td><?php echo htmlspecialchars($user['Nombre']); ?></td>
											<td><?php echo htmlspecialchars($user['Apellido']); ?></td>
											<td><?php echo htmlspecialchars($user['DNI']); ?></td>
											<td><?php echo htmlspecialchars($user['Celular']); ?></td>
											<td><?php echo htmlspecialchars($user['Correo']); ?></td>
											<td><?php echo htmlspecialchars($user['Usuario']); ?></td>
											<td>
												<span class="label <?php echo ($user['Privilegio'] === 'INACTIVO') ? 'label-danger' : 'label-success'; ?>">
													<?php echo htmlspecialchars($user['Privilegio']); ?>
												</span>
											</td>
											<td><?php echo htmlspecialchars($user['FechaCreacion']); ?></td>
											<td>
												<button type="button" class="btn btn-success btn-raised btn-xs" title="Actualizar" 
														onclick="cargarEditar(<?php echo htmlspecialchars(json_encode($user)); ?>)">
													<i class="zmdi zmdi-refresh"></i>
												</button>
												<?php if ($user['Privilegio'] !== 'INACTIVO'): ?>
													<form action="../src/controller/Cusuarios.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de deshabilitar a este usuario?');">
														<input type="hidden" name="accion" value="deshabilitar">
														<input type="hidden" name="idPersona" value="<?php echo $user['IdPersona']; ?>">
														<button type="submit" class="btn btn-danger btn-raised btn-xs" title="Deshabilitar">
															<i class="zmdi zmdi-block"></i>
														</button>
													</form>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="10">No hay usuarios registrados.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
					<div class="text-right" style="margin-top: 20px;">
						<button type="button" class="btn btn-danger btn-raised" data-toggle="modal" data-target="#modalUsuario" onclick="resetFormulario()">
							<i class="zmdi zmdi-plus"></i> &nbsp; Nuevo Usuario
						</button>
					</div>
				</div>
			</div>	
		</div>
	</section>

	<!-- VENTANA EMERGENTE (MODAL) PARA REGISTRAR / ACTUALIZAR USUARIO -->
	<div class="modal fade" id="modalUsuario" tabindex="-1" aria-labelledby="modalUsuarioLabel" aria-hidden="true">		
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="panel panel-danger">
					<div class="panel-heading">
						<h3 class="panel-title" id="tituloModal"><i class="zmdi zmdi-account-add"></i> &nbsp; NUEVO USUARIO</h3>
					</div>
					<div class="panel-body">
						<form action="../src/controller/Cusuarios.php" method="POST" id="formUsuario">
							<input type="hidden" name="accion" id="inputAccion" value="registrar">
							<input type="hidden" name="idPersona" id="inputIdPersona" value="">
							<fieldset>
								<legend><i class="zmdi zmdi-account"></i> &nbsp; Complete los Datos</legend>
								<div class="container-fluid">
									<div class="row">
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Nombres</label>
												<input class="form-control" type="text" name="nombre" id="inputNombre" required maxlength="100">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Apellidos</label>
												<input class="form-control" type="text" name="apellido" id="inputApellido" required maxlength="100">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">DNI</label>
												<input class="form-control" type="number" name="dni" id="inputDni" required min="10000000" max="99999999">
											</div>
										</div>
										<div class="col-xs-12 col-sm-6">
											<div class="form-group label-floating">
												<label class="control-label">Celular</label>
												<input class="form-control" type="text" name="celular" id="inputCelular" required maxlength="10">
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group label-floating">
												<label class="control-label">Correo Electrónico</label>
												<input class="form-control" type="email" name="correo" id="inputCorreo" maxlength="100">
											</div>
										</div>
										<div class="col-xs-12 col-sm-4">
											<div class="form-group label-floating">
												<label class="control-label">Usuario</label>
												<input class="form-control" type="text" name="usuario" id="inputUsuario" required maxlength="100">
											</div>
										</div>
										<div class="col-xs-12 col-sm-4">
											<div class="form-group label-floating">
												<label class="control-label">Contraseña (Dejar en blanco para mantener)</label>
												<input class="form-control" type="password" name="contrasenia" id="inputContrasenia" maxlength="100">
											</div>
										</div>
										<div class="col-xs-12 col-sm-4">
											<div class="form-group label-floating">
												<label class="control-label">Privilegio</label>
												<select name="privilegio" id="selectPrivilegio" class="form-control" required>
													<option value="" disabled selected>Seleccione</option>
													<option value="ADMIN">ADMIN</option>
													<option value="MASTER">MASTER</option>
													<option value="INACTIVO">INACTIVO (Deshabilitado)</option>
												</select>
											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<p class="text-center" style="margin-top: 20px;">
								<button type="submit" class="btn btn-danger btn-raised btn-sm" id="btnSubmitModal"><i class="zmdi zmdi-floppy"></i> AGREGAR USUARIO</button>
							</p>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
	function resetFormulario() {
		document.getElementById('formUsuario').reset();
		document.getElementById('inputAccion').value = 'registrar';
		document.getElementById('inputIdPersona').value = '';
		document.getElementById('tituloModal').innerHTML = '<i class="zmdi zmdi-account-add"></i> &nbsp; NUEVO USUARIO';
		document.getElementById('btnSubmitModal').innerHTML = '<i class="zmdi zmdi-floppy"></i> AGREGAR USUARIO';
	}

	function cargarEditar(user) {
		document.getElementById('inputAccion').value = 'actualizar';
		document.getElementById('inputIdPersona').value = user.IdPersona;
		document.getElementById('inputNombre').value = user.Nombre;
		document.getElementById('inputApellido').value = user.Apellido;
		document.getElementById('inputDni').value = user.DNI;
		document.getElementById('inputCelular').value = user.Celular;
		document.getElementById('inputCorreo').value = user.Correo;
		document.getElementById('inputUsuario').value = user.Usuario;
		document.getElementById('inputContrasenia').value = '';
		document.getElementById('selectPrivilegio').value = user.Privilegio;
		document.getElementById('tituloModal').innerHTML = '<i class="zmdi zmdi-account-box"></i> &nbsp; ACTUALIZAR USUARIO';
		document.getElementById('btnSubmitModal').innerHTML = '<i class="zmdi zmdi-floppy"></i> ACTUALIZAR USUARIO';
		
		$('#modalUsuario').modal('show');
	}
	</script>
<?php 
session_write_close();
?>
