<?php
ob_start();
session_name('inicio_sesion');
session_start();
require_once "../dompdf/autoload.inc.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Inicio</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="../../public/resources/css/main.css">
</head>
<body>
    <style>
        .full-box {
            overflow-y: auto; /* Para permitir el desplazamiento vertical */
            height: 100vh; /* Asegura que tome toda la altura de la ventana */
        }
    </style>
    <section class="full-box dashboard">
    <br>
    <br>
        <div class="col-sm-2 text-center" >
            
                <div class="col-sm-12">
                    <img src="../../public/resources//assets//icons//logoGP.png" alt="Grupo Perusis S.A.C." class="icon-size">
                </div>
                <div class="col-sm-12">
                    <h5 for="">Jr.Moquegua Nro. 190 PUNO - PUNO - PUNO	</h5>
                </div>
            </div>
            <div class="col-sm-2 text-center" >
                <div class="col-sm-12">
                    <img src="../../public/resources/assets/icons/logoMp.png" alt="Mi panel S.A.C." class="icon-size">
                </div>
                <div class="col-sm-12">
                    <h5 for="">Jr.Moquegua Nro. 190 PUNO - PUNO - PUNO	</h5>
                </div>
            </div>
            <div class="col-sm-2 text-center" >
                <div class="col-sm-12">
                    <img src="../../public/resources/assets/icons/logoOs.png" alt="Open Store S.A.C." class="icon-size">
                </div>
                <div class="col-sm-12">
                    <h5 for="">Jr.Moquegua Nro. 190 PUNO - PUNO - PUNO	</h5>
                </div>
            </div>
            <div class="col-sm-6 text-center">
                <h1 class="tittle"> <strong>REPORTE DEL DÍA</strong></h1>
                <h4 class="">ÓRDENES DE COMPRA</h4>
                <h3 class="">N° GP-00001</label><br>
                

            </div>    
        </div>
        <div class="container-fluid">
            <br>
            <br>
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title text-dark">
                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; <strong>LISTA DE ORDENES POR FASE  </strong> 
                    </h3>
                </div>
                <div class="panel-body">
                    <table >
                        <tr>
                            <th>Empresa:</th>
                            <td>&nbsp;Grupo Perusis S.A.C. / Open Store S.A.C / Mi Panel S.A.C. </td>
                        </tr>
                        <tr>
                            <th>Usuario:</th>
                            <td>&nbsp;<?php echo htmlspecialchars($_SESSION['usuario']) ?></td>
                        </tr>
                        <tr>
                            <th>Fecha y Hora:</th>
                            <td>&nbsp;<?php echo date(' d F Y h:i A');?></td>
                        </tr>
                    </table>
                    <br>
                    <!-- Fase de compromiso-->
                    <div class="container-fluid">
                        <div class="panel">
                            <div class="panel-heading">
                                <h3 class="panel-title">
                                    <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; FASE: COMPROMISO
                                </h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-hover text-center" id="rpcompromiso" >
                                        <thead>
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">N° OC</th>
                                                <th class="text-center">ENTIDAD CONTRATANTE</th>
                                                <th class="text-center">MONTO</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php echo $_SESSION['COMPROMISO'];?>
                                        </tbody>
                                    </table>
                                    <div class="text-right">Total Fase Compromiso: S/ <?php echo $_SESSION['COMPROMISOt'];?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Fase de devengado-->
                    <div class="container-fluid">
                        <div class="panel">
                            <div class="panel-heading">
                                <h3 class="panel-title">
                                    <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; FASE: DEVENGADO
                                </h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-hover text-center" id="rpdevengado">
                                        <thead>
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">N° OC</th>
                                                <th class="text-center">ENTIDAD CONTRATANTE</th>
                                                <th class="text-center">MONTO</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php echo $_SESSION['DEVENGADO'];?>
                                        </tbody>
                                    </table>
                                    <div class="text-right" >Total Fase Devengado: S/ <?php echo $_SESSION['DEVENGADOt'];?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Fase de girado-->
                    <div class="container-fluid">
                        <div class="panel">
                            <div class="panel-heading">
                                <h3 class="panel-title">
                                    <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; FASE: GIRADO
                                </h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-hover text-center" id="rpgirado">
                                        <thead>
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">N° OC</th>
                                                <th class="text-center">ENTIDAD CONTRATANTE</th>
                                                <th class="text-center">MONTO</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php echo $_SESSION['GIRADO'];?>
                                        </tbody>
                                    </table>
                                    <div class="text-right">Total Fase Girado: S/ <?php echo $_SESSION['GIRADOt'];?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-right"><strong>Total: S/ <?php echo $_SESSION['total'];?></strong></div>
                </div>
            </div>
        </div>
    
    </section>

<!--====== Scripts -->
<script src="/SGCobranzas/public/resources/js/jquery-3.1.1.min.js"></script>
<script src="/SGCobranzas/public/resources/js/sweetalert2.min.js"></script>
<script src="/SGCobranzas/public/resources/js/bootstrap.min.js"></script>
<script src="/SGCobranzas/public/resources/js/material.min.js"></script>
<script src="/SGCobranzas/public/resources/js/ripples.min.js"></script>
<script src="/SGCobranzas/public/resources/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="/SGCobranzas/public/resources/js/main.js"></script>
<!-- JavaScript de DataTables -->
<!-- <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script> -->
<script>
$.material.init();
</script>
</body>
</html>
<?php
$html = ob_get_clean();

use Dompdf\Dompdf;
use Dompdf\Options;
$opciones = new Options();
$opciones->set('defaultfont','courier');

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('letter');
$dompdf->render();

$dompdf->stream('Reporte_OC.pdf',array('Attachment'=>false));

?>