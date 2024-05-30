<?php
session_start();
// echo 'nose'.$_SESSION['usuarioL'];
include_once '../src/view/layouts/header.php'; 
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
			<h1 class="text-titles">Ordenes <small> Retrasadas</small></h1>
			</div>
		</div>
		<div class="full-box text-center" style="padding: 30px 10px;">
			<article class="full-box tile">
				<div class="full-box tile-title text-center text-titles text-uppercase">
					Municipalidad de Puno OC 345
				</div>
				
			</article>
			<article class="full-box tile">
				<div class="full-box tile-title text-center text-titles text-uppercase">
					Municipalidad de Puno OC 345
				</div>				
			</article>
			<article class="full-box tile">
				<div class="full-box tile-title text-center text-titles text-uppercase">
					Municipalidad de Puno OC 345
				</div>
			</article>
		</div>
		<div class="container-fluid">
			<div class="page-header">
				<h1 class="text-titles">Ultimos <small>Reportes </small></h1>
			</div>
		</div>

		<div class="container-fluid">
			<div class="panel panel-secondary">
				
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-hover text-center">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">USUARIO</th>
									<th class="text-center">FECHA</th>
									<th class="text-center">HORA</th>
									<th class="text-center">MONTO</th>
									<th class="text-center">VER REPORTE</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>1</td>
									<td>Rainer</td>
									<td>29/Abril/2024</td>
									<td>12:00 am</td>
									<td>S/1289.00</td>
									<td>
										<a href="#!" class="btn btn-warning btn-raised btn-xs">
											PDF&nbsp;
											<i class="zmdi zmdi-file"></i>
										</a>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<nav class="text-center">
					<ul class="pagination pagination-sm">
						<li class="disabled"><a href="javascript:void(0)">«</a></li>
						<li class="active"><a href="javascript:void(0)">1</a></li>
						<li><a href="javascript:void(0)">2</a></li>
						<li><a href="javascript:void(0)">3</a></li>
						<li><a href="javascript:void(0)">4</a></li>
						<li><a href="javascript:void(0)">5</a></li>
						<li><a href="javascript:void(0)">»</a></li>
					</ul>
					</nav>
				</div>
			</div>
		</div>
	</section>
<?php include_once '../src/view/layouts/footer.php'; ?>