<?php
session_name('inicio_sesion');
session_start();
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
}
if (empty($_SESSION['generar_r']) && $_SESSION['generar_r'] != 'generar_r')
{
    $_SESSION['generar_r'] = 'generar_r';
	header('location: ../src/controller/Cgenerar_r.php');
}else{
	// unset($_SESSION['generar_r']);
}

?>
<!-- Content page-->
<section class="full-box dashboard-contentPage">
        <!-- NavBar -->
            <nav class="full-box dashboard-Navbar">
                <ul class="full-box list-unstyled text-right">
                    <li class="pull-left">
                        <a href="#!" class="btn-menu-dashboard"
                        ><i class="zmdi zmdi-more-vert"></i
                        ></a>
                    </li>
                    <!-- <li>
                        <a href="search.html" class="btn-search">
                        <i class="zmdi zmdi-search"></i>
                        </a>
                    </li> -->
                </ul>   
            </nav>
    
            <!--Cabercera Reporte-->
            <div class="container-fluid">
                <!--EMPRESA A GENERAR REPORTE-->
                <ul class="breadcrumb breadcrumb-tabs">
                    <li>
                        <a href="?registros=reportes_general" class="btn btn-danger">
                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; Reporte General
                        </a>
                    </li>
                    <li>
                        <a href="?registros=peru_sis_r" class="btn btn-danger">
                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; Grupo Perusis S.A.C.
                        </a>
                    </li>
                    <li>
                        <a href="?registros=open_store_r" class="btn btn-info">
                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; Open Store S.A.C
                        </a>
                    </li>
                    <li>
                        <a href="?registros=mi_panel_r" class="btn btn-warning">
                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; Mi Panel S.A.C
                        </a>
                    </li>
                </ul>

<?php
if(isset($_GET['registros']) && $_SERVER['REQUEST_METHOD'] === 'GET'){
    if($_GET['registros'] === 'peru_sis_r' ||
        $_GET['registros'] === 'open_store_r' ||
        $_GET['registros'] === 'mi_panel_r'){

            include_once $_GET['registros'].".php";
        }
        else{
            include_once "reportes_general.php";
        }
}
else{
    include_once "reportes_general.php";
    unset($_SESSION['mensaje']);
    session_write_close();
}
?>


