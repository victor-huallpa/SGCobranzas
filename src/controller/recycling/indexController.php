<?php
require_once '../model/indexModel.php';
session_start();

// Clase para mostrar últimos OC vencidos
class IndexC {
    // Propiedades
    private $objIndexM;
    private $datosOCV;

    // Constructor: inicializa el modelo y valida días
    function __construct() {
        $this->objIndexM = new IndexModel();
        $this->validarDias();
    }

    // Método para traer y verificar las órdenes de compra de los últimos 30 días
    private function validarDias() {
        $filas = $this->objIndexM->seleccionarOC();
        if (!empty($filas)) {
            $fechasI = array_column($filas, 'FechaInterna');
            $fechasV = array_column($filas, 'FechaVencimiento');
            $PDFs = array_column($filas, 'PDF');
            $ruc = array_column($filas, 'RUC');
            $this->datosOCV = [$fechasI, $fechasV, $PDFs, $ruc];
        }
    }

    // Método para mostrar OC vencidas y nombre de entidad
    public function mostrarOCV() {
        $_SESSION['ordenCV'] = '';

        foreach ($this->datosOCV[0] as $index => $fechaI) {
            $fechaV = $this->datosOCV[1][$index]; // Obtener la fecha de vencimiento correspondiente
            $diferencia = $this->calcularDiferenciaDias($fechaI, $fechaV);

            if ($diferencia > 1) {
                $pdfBase64 = $this->prepararPDF($this->datosOCV[2][$index]);
                $nombreE = $this->objIndexM->seleccionarE($this->datosOCV[3][$index]);
                $this->agregarOrdenCV($nombreE['Entidad'], $pdfBase64);
            }
        }

        $_SESSION['mostrarOC'] = 'mostrarOC';
        header('location: ../../public/index.php');
        exit();
    }

    // Método para calcular la diferencia en días entre dos fechas
    private function calcularDiferenciaDias($fechaI, $fechaV) {
        $fechaI_obj = new DateTime($fechaI);
        $fechaV_obj = new DateTime($fechaV);
        $diferencia = $fechaI_obj->diff($fechaV_obj);
        return $diferencia->days;
    }

    // Método para preparar el PDF para mostrar
    private function prepararPDF($pdf) {
        return 'data:application/pdf;base64,' . base64_encode($pdf);
    }

    // Método para agregar la orden CV a la sesión
    private function agregarOrdenCV($nombreEntidad, $pdfBase64) {
        $_SESSION['ordenCV'] .= '
            <article class="full-box tile">
                <div class="full-box tile-title text-center text-titles text-uppercase">
                    ' . htmlspecialchars($nombreEntidad) . '
                </div>
                <embed src="' . $pdfBase64 . '" type="application/pdf" width="290" height="190">
            </article>
        ';
    }

    //traer ulitmos reportes
    private function ultimosR(){

    }
    //mostrar ulitmos reportes en index
    private function mostrarUltimosR(){

    }
}

// Crear el objeto IndexC y mostrar OC vencidas
$objindex = new IndexC();
$objindex->mostrarOCV();
?>
