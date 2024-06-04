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
                    // echo "los dias retrazados son: $OCvencidas";
                }
            }
        }
        else{
            $_SESSION['mostrar_ov'] = 'NO HAY ORDENES DE COMPRA VENCIDAS';
        }
        $_SESSION['mostrarOC'] = 'mostrarOC';
        header('location: ../../public/index.php');
        exit();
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
                ' . htmlspecialchars($entidad) . '
            </div>
            <embed src="' . $pdf . '" type="application/pdf" width="290" height="190">
        </article>';
    }

    //prepara datos para mostrar ultimos reportes realizados del dia
    public function prepararSR(){
        
    }
    //solictur mostrar ultimos ultimos reportes realizados
    public function soliR(){

    }
}
$objPrincipal = new PrincipalC();
$objPrincipal->prepararOC();