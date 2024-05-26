<?php
class RegistroOC {
    private $ordenCompra;
//INFORMACION BASICA
    //validar fase de la orden de compra
    public function validarFaseOC($datosOC){
        if(!empty($datosOC[0]) && ($datosOC[0] === 'COMPROMISO' || $datosOC[0] === 'DEVENGADO' || $datosOC[0] === 'GIRADO' )){
            $this->ordenCompra['false'] = $datosOC[0];
            $this->validarEstadoOC($datosOC[1]);
            echo 'fase correcta';
        }else{
            echo 'fase incorrecta';
        }
    }
    //validar estado de la orden de compra
    private function validarEstadoOC($datosOC){
        if(!empty($datosOC) && ($datosOC === 'P - PENDIENTE' || $datosOC === 'N - HABILITADO PARA TRANSMISION' || $datosOC === 'T - TRANSMITIDO' || $datosOC === 'A - APROBADO' || $datosOC === 'R - RECHAZADO' )){
            $this->ordenCompra['estado'] = $datosOC[1];
            echo ' estado correcta ';
        }else{
            echo ' estado incorrecto ';
        }
    }
    // public function ordernCBasico($datosOC){
    //     if(!empty($datosOC) && $datosOC[0] !== '' && $datosOC[1] !== '' && $datosOC[2] !== '' && $datosOC[3] !== '' && $datosOC[4] !== '' && $datosOC[5] !== '' && $datosOC[6] !== ''){
    //         echo 'llegaste';
    //     }
    // }

    private function almacenarOC(){

    }
}
$datosOC = ['COMPROMISO','P - PENDIENTE'];
// $datosOCB = ['nOC', 'fecha', 'mostoA', 'unidadEjecutora', 'expeSiaf', 'nGuiaRemision', 'nFacElectronica'];
$objRegistroOC->validarFaseOC($datos);
// $objRegistroOC->ordernCBasico($datosOCB);

?>