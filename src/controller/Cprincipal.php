<?php
session_name('inicio_sesion');
session_start();
include_once "../model/Mprincipal.php";
class PrincipalC{
    //propiedades 
    private $objprincipalM;
    function __construct()
    {
        $this->objprincipalM = new principalM();
    }
    //solicitar mostrar OC
    private function solicitudOC(){
        $datos = $this->objprincipalM->seleccionOC();
        if(!empty($datos)){
            $fechaV = array_column($datos, 'FechaVencimiento');
            $idEntidad = array_column($datos, 'idEntidad');
            $PDFs = array_column($datos, 'PDF');
            $datos = [$fechaV, $idEntidad, $PDFs];
            return $datos;
        }else{
            return false;
        }
    }
    // preparar datos para mostrar ordenes de compras con 30 días de retrazadas
    public function prepararOC(){
        $datos = $this->solicitudOC();
        if($datos){
        $_SESSION['mostrar_ov'] = '';
            foreach($datos[0] as $index => $fechaV){
                $OCvencidas = $this->validarDias($fechaV);
                if(isset($OCvencidas) && $OCvencidas > 0)//mostrar ordenes vecnidas
                {
                    $pdf_base_64 = 'data:application/pdf;base64,' . base64_encode($datos[2][$index]);
                    $entidad = $this->objprincipalM->seleccionarE($datos[1][$index]);
                    $this->mostrarOC($pdf_base_64, $entidad);
                }
            }
        }
        else{
            $_SESSION['mostrar_ov'] = 'NO HAY ORDENES DE COMPRA VENCIDAS';
        }
    }
    //validar dias de retrazo
    private function validarDias($Fvencimiento){
        $Factual = date('Y-m-d'); // Usar 'Y-m-d' en lugar de 'y-m-d-s' para el formato correcto
        // Crear objetos DateTime
        $obj_fecha_a = new DateTime($Factual);
        $obj_fecha_v = new DateTime($Fvencimiento);
        // Calcular diferencia
        $tiempo_transcurrido = $obj_fecha_v->diff($obj_fecha_a);
        // Convertir diferencias a días
        $dias_retrazados = $tiempo_transcurrido->days;
        //verificar si son dias atrazados o queda días
        if($obj_fecha_v > $obj_fecha_a){
            $dias_retrazados = -$dias_retrazados;
        }
        // echo "Días retrazados: $dias_retrazados<br>";
        return $dias_retrazados;
    }
    //mostrar las ordenes de compra vencidas
    private function mostrarOC($pdf, $entidad){
        $_SESSION['mostrar_ov'] .= '
        <article class="full-box tile">
            <div class="full-box tile-title text-center text-titles text-uppercase">
                ' . htmlspecialchars($entidad['Entidad']) . '
            </div>
            <embed src="'. $pdf . '" type="application/pdf" width="290" height="190">
        </article>';
    }

    //prepara datos para mostrar ultimos reportes realizados del dia
    public function prepararR(){
        $reportes = $this->solicitarR();
        $_SESSION['ultimos_r'] = '';
        if($reportes){
            foreach ($reportes as $item) {
               echo  $this->mostrar_ultimos_r($item);
                echo "<br>";
            }
        }else {
            $_SESSION['ultimos_r'] = "No se encontraron reportes de cobranzas para mostrar.";
        }
    }
    //mostrar los ultimos reportes generados por los usuarios
    private function mostrar_ultimos_r($reporte_oc){
        $_SESSION['ultimos_r'] .= '
        <tr>
            <td>'.$reporte_oc['IdReporte'].'</td>
            <td>'.$reporte_oc['Nombre'].'</td>
            <td>'.$reporte_oc['FechaReporte'].'</td>
            <td>'.$reporte_oc['HoraReporte'].'</td>
            <td>S/'.$reporte_oc['montoAdeudo'].'</td>
            <td>
                <a href="#!" class="btn btn-warning btn-raised btn-xs">
                    PDF&nbsp;
                    <i class="zmdi zmdi-file"></i>
                </a>
            </td>
        </tr>
        ';
    }
    //solictur mostrar ultimos ultimos reportes realizados
    public function solicitarR(){
        $fecha_h = date("Y-m-d");
        $fecha_a = date("Y-m-d", strtotime("-5 day ", strtotime($fecha_h)));
        $reporte = $this->objprincipalM->consulta_reportes($fecha_a, $fecha_h);
        return isset($reporte) ? $reporte : false;
    }
}
$objPrincipal = new PrincipalC();
$objPrincipal->prepararOC();
$objPrincipal->prepararR();
$_SESSION['mostrarOC'] = 'mostrarOC';
header('location: ../../public/index.php');
session_write_close();
exit();