<?php
session_name('inicio_sesion');
session_start();
///SGCobranzas/public/index.php
if($_SERVER['REQUEST_METHOD'] === 'GET'){
	if(isset($_GET['navegacion'])){
		$_SESSION['navegar'] = $_GET['navegacion'];
		unset($_GET['navegacion']);
		// echo "<script>alert('".$_SESSION['navegar']."')</script>";	
	}
	elseif(isset($_GET['accion'])){
		if($_GET['accion'] === 'salir'){//crear un pop up para confirmar cerar sesion y validar;
			header('location: ../src/controller/Csession.php');
			unset($_GET['accion']);
		}
		else{
			unset($_GET['accion']);
		}
	}
}else{
	// unset($_SESSION['navegar']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Inicio</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="/SGCobranzas/public/resources/css/main.css">
</head>

<body>
	<!-- SideBar -->
	<section class="full-box cover dashboard-sideBar">
		<div class="full-box dashboard-sideBar-bg btn-menu-dashboard"></div>
		<div class="full-box dashboard-sideBar-ct">
			<!--SideBar Title -->
			<div class="full-box text-uppercase text-center text-titles dashboard-sideBar-title">
				PERUSIS S.A.C. <i class="zmdi zmdi-close btn-menu-dashboard visible-xs"></i>
			</div>
			<!-- SideBar User info -->
			<div class="full-box dashboard-sideBar-UserInfo">
				<figure class="full-box">
					<img src="/SGCobranzas/public/resources/assets/avatars/AdminMaleAvatar.png" alt="UserIcon">
					<figcaption class="text-center text-titles">
					<?php echo isset($_SESSION['usuario'])?htmlspecialchars($_SESSION['usuario']):'PERUSIS';?>
					</figcaption>
				</figure>
				<ul class="full-box list-unstyled text-center">
					<li>
						<a href="?navegacion=datos_u" title="Mis datos">
							<i class="zmdi zmdi-account-circle"></i>
						</a>
					</li>
					<li>
						<a href="?accion=salir" title="salir">
							<i class="zmdi zmdi-settings"></i>
						</a>
					</li>
					<!-- <li>
						<a href="#" title="Salir del sistema" class="btn-exit-system">
							<i class="zmdi zmdi-power"></i>
						</a>
					</li> -->
				</ul>
			</div>
			<!-- SideBar Menu -->
			<ul class="list-unstyled full-box dashboard-sideBar-Menu">
				<li>
					<a href="?navegacion=principal">
						<i class="zmdi zmdi-balance zmdi-hc-fw "></i> Dashboard
					</a>
				</li>
				<li>
					<a href="#!" class="btn-sideBar-SubMenu">
						<i class="zmdi zmdi-case zmdi-hc-fw"></i> Ordenes de Compra <i class="zmdi zmdi-caret-down pull-right"></i>
					</a>
					<ul class="list-unstyled full-box">
						<li>
							<a href="?navegacion=registrar"><i class="zmdi zmdi-book zmdi-hc-fw"></i> Registrar OC</a>
						</li>
						<li>
							<a href="?navegacion=modificar"><i class="zmdi zmdi-book zmdi-hc-fw"></i> Modificar OC</a>
						</li>
						<li>
							<a href="?navegacion=generarR"><i class="zmdi zmdi-labels zmdi-hc-fw"></i> Generar Reporte de OC</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="#!" class="btn-sideBar-SubMenu">
						<i class="zmdi zmdi-account-add zmdi-hc-fw"></i> Administar <i class="zmdi zmdi-caret-down pull-right"></i>
					</a>
					<ul class="list-unstyled full-box">
						<li>
							<a href="?navegacion=proveedores"><i class="zmdi zmdi-account zmdi-hc-fw"></i>Proveedores</a>
						</li>
						<li>
							<a href="?navegacion=entidades"><i class="zmdi zmdi-male-female zmdi-hc-fw"></i>Entidades</a>
						</li>
						<li>
							<a href="?navegacion=usuarios"><i class="zmdi zmdi-male-female zmdi-hc-fw"></i>Usuarios</a>
						</li>
						<li>
							<a href="?navegacion=ordenesC"><i class="zmdi zmdi-male-female zmdi-hc-fw"></i>Ordenes de Compra</a>
						</li>
					</ul>
				</li>
				<!-- <li>
					<a href="#">
						<i class="zmdi zmdi-book-image zmdi-hc-fw"></i> Catalogo
					</a>
				</li> -->
			</ul>
		</div>
	</section>
<?php session_write_close();?>
