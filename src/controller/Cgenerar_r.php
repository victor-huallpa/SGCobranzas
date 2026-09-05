<?php
include_once "../model/Mgenerar_r.php"; 
session_name('inicio_sesion');
session_start();

class GenerarR{
    //propiedades
    private $total_m = 0;
    private $obj_generar_m;
    private $total_m_P = 0;
    private $total_m_m = 0;
    private $total_m_o = 0;

    //constructor
    function __construct()
    {
        $this->obj_generar_m = new GenerarReporte();
    }
    //traer datos para mostrar en las tablas
    public function datos_reporte(){
        $fases = ['COMPROMISO', 'DEVENGADO', 'GIRADO', 'PAGADO'];
        foreach ($fases as $fase) {
            $datos_r = $this->obj_generar_m->seleccion_oc_por_fase($fase);
            if($datos_r){
                // print_r($datos_r);
                $this->preparar_r($datos_r,$fase);
            }else{
                $_SESSION [$fase] = "Nose encontraron ordenenes de compra en esta fase de ".$fase;
            }
        }
        $_SESSION['total'] = number_format($this->total_m, 2);
        $this->total_m = 0;
    }
    //preparar datos para generar reporte
    private function preparar_r($datos_oc,$fase){
        $_SESSION[$fase] = '';
        $monto_total=0;
         // Recorrer el array de datos y generar las filas de la tabla
        foreach ($datos_oc as $index => $oc) {
            $NumeroOC = htmlspecialchars($oc['NumeroOC']);
            $Entidad = htmlspecialchars($oc['Entidad']);
            $MontoAdeudo = htmlspecialchars($oc['MontoAdeudo']);

            $monto_total += $MontoAdeudo; 
            // Genera la fila de la tabla
            $_SESSION[$fase] .= '
            <tr>
                <td class="text-center">' . ($index + 1) . '</td>
                <td class="text-center">' . $NumeroOC . '</td>
                <td class="text-center">' . $Entidad . '</td>
                <td class="text-center">s/' . number_format($MontoAdeudo, 2) . '</td>
            </tr>';
        }
        $this->total_m += $monto_total;
        $_SESSION[$fase.'t'] = number_format($monto_total, 2);
        // echo $_SESSION[$fase.'t'];
    }

    //mostrar datos por empresa
    public function datos_reporte_e(){
        $fases = ['COMPROMISO', 'DEVENGADO', 'GIRADO', 'PAGADO'];
        $proveedores = ['MI PANEL S.A.C.', 'OPEN STORE S.A.C.', 'GRUPO PERUSIS S.A.C'];

        // Array para almacenar los totales por proveedor
        $totales_proveedores = [];

        foreach ($proveedores as $proveedor) {
            $total_proveedor = 0; // Inicializar total para cada proveedor

            foreach ($fases as $fase) {
                $datos_r = $this->obj_generar_m->seleccion_oc_por_fase_proveedor($fase, $proveedor);
                if ($datos_r) {
                    $this->preparar_r_e($datos_r, $fase, $proveedor);
                } else {
                    $_SESSION[$fase . '_' . $proveedor] = "No se encontraron órdenes de compra en la fase de $fase para el proveedor $proveedor.";
                }
                $total_proveedor += $this->total_m_P; // Acumular el total de la fase en el total del proveedor
                $this->total_m_P = 0; // Reiniciar el total por fase para la siguiente iteración
            }

            // Almacenar el total del proveedor en la sesión
            $_SESSION['total_' . $proveedor] = number_format($total_proveedor, 2);
            $totales_proveedores[$proveedor] = $total_proveedor; // Guardar el total en el array de totales
        }

        // // Opcional: mostrar los totales por proveedor para depuración
        // foreach ($totales_proveedores as $proveedor => $total) {
        //     echo "Total de $proveedor: s/" . number_format($total, 2) . "<br>";
        // }
    }

    //preparar los datos por proveedor y fase:
    private function preparar_r_e($datos_oc, $fase, $proveedor){
        $_SESSION[$fase . '_' . $proveedor] = '';
        $monto_total = 0;

        // Recorrer el array de datos y generar las filas de la tabla
        foreach ($datos_oc as $index => $oc) {
            $NumeroOC = htmlspecialchars($oc['NumeroOC']);
            $Entidad = htmlspecialchars($oc['Entidad']);
            $MontoAdeudo = htmlspecialchars($oc['MontoAdeudo']);

            $monto_total += $MontoAdeudo;
            // Genera la fila de la tabla
            $_SESSION[$fase . '_' . $proveedor] .= '
            <tr>
                <td class="text-center">' . ($index + 1) . '</td>
                <td class="text-center">' . $NumeroOC . '</td>
                <td class="text-center">' . $Entidad . '</td>
                <td class="text-center">s/' . number_format($MontoAdeudo, 2) . '</td>
            </tr>';
        }

        $this->total_m_P = $monto_total;
        $_SESSION[$fase . $proveedor . 't'] = number_format($monto_total, 2);
    }

}
$obj_reporte = new GenerarR();
$obj_reporte->datos_reporte();
$obj_reporte->datos_reporte_e();
// echo $_SESSION['DEVENGADOGRUPO PERUSIS S.A.Ct'];
// echo $_SESSION['PAGADO_GRUPO PERUSIS S.A.C'];
echo $_SESSION['total_GRUPO PERUSIS S.A.C'];
header('location: ../../public/index.php');
session_write_close();