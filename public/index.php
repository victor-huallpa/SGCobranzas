<?php
session_start();
echo 'nose'.$_SESSION['usuarioL'];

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
	</section>
<?php include_once '../src/view/layouts/footer.php'; ?>