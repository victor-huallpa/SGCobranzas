<?php
include_once "../model/Mmodificar.php"; 
session_name('inicio_sesion');
session_start();

class ModificarC{
    //propiedades
    private $obj_registro_m;

    //constructor
    function __construct()
    {
        $this->obj_registro_m = new ModificarM();
    }
    //funciones

    //validar datos de actualizacion
    public function validar_up(){
        $idOC = $_POST['idOC'];
        $newFase = $_POST['fase'];
        $newEstado = $_POST['estado'];
        $currentFase = $_POST['currentFase'];
        $datos = [$idOC, $newFase, $newEstado];
        print_r($datos);
        // Validar que la fase no retroceda
        $validFaseChange = true;

        $fases = ["COMPROMISO" => 1, "DEVENGADO" => 2, "GIRADO" => 3, "PAGADO" => 4];
        
        if ($fases[$newFase] < $fases[$currentFase]) {
            $validFaseChange = false;
        }
        if ($validFaseChange) {
            $result = $this->obj_registro_m->updateOrder($idOC, $newFase, $newEstado);

            if ($result) {
                echo "Orden de compra actualizada correctamente.";
            } else {
                echo "Error al actualizar la orden de compra.";
            }
        } else {
            echo "No se puede retroceder en las fases.";
        }
    }
    //filtrar datos
    public function filtrador(){
        $numeroOC = isset($_POST['buscaroc']) && $_POST['buscaroc'] !== '' ? $_POST['buscaroc'] : null;
        $entidad = isset($_POST['entidad']) && $_POST['entidad'] !== '' ? $_POST['entidad'] : null;
        $fase = isset($_POST['fase']) && $_POST['fase'] !== 'todosF' && $_POST['fase'] !== '' ? $_POST['fase'] : null;
        $estado = isset($_POST['estado']) && $_POST['estado'] !== 'todosE' && $_POST['estado'] !== '' ? $_POST['estado'] : null;
    
        // Crear el array de datos para la función filtrador_selecc
        $datosOC = [
            $numeroOC,
            $entidad,
            $fase,
            $estado
        ];
        // Llamar a la función filtrador_selecc
        $resultado = $this->obj_registro_m->filtrador_selecc($datosOC);

        // Manejar los resultados
        if ($resultado) {
            $this->preparar_oc($resultado);
        }
    }
    //mostrar datos orden de compra
    public function mostrar_oc(){
        $datos_oc = $this->obj_registro_m->seleccion_oc();
        $this->preparar_oc($datos_oc);
    }
    //preprarar datos de orden de compra
    public function preparar_oc($datos_oc){
        if(isset($datos_oc)){
            $_SESSION['orden_compra'] = '';
             foreach ($datos_oc as $index => $oc) {
                $idOC = htmlspecialchars($oc['idOC']);
                $NumeroOC = htmlspecialchars($oc['NumeroOC']);
                $Entidad = htmlspecialchars($oc['Entidad']);
                $RegistroSIAF = htmlspecialchars($oc['RegistroSIAF']);
                $UnidadEjecutora = htmlspecialchars($oc['UnidadEjecutora']);
                $Fase = htmlspecialchars($oc['Fase']);  
                $Estado = htmlspecialchars($oc['Estado']);
                $MontoAdeudo = htmlspecialchars($oc['MontoAdeudo']);

                    // Genera la fila de la tabla
                $_SESSION['orden_compra'] .= '
                <tr>
                    <form action="../src/controller/Cmodificar.php" method="POST">
                        <td>' . ($index + 1) . '</td>
                        <td>' . $NumeroOC . '</td>
                        <td>' . $Entidad . '</td>
                        <td>' . $RegistroSIAF . '</td>
                        <td>' . $UnidadEjecutora . '</td>
                        <td>
                            <select name="fase">
                                <option value="COMPROMISO"' . ($Fase == 'COMPROMISO' ? ' selected' : '') . '>C</option>
                                <option value="DEVENGADO"' . ($Fase == 'DEVENGADO' ? ' selected' : '') . '>D</option>
                                <option value="GIRADO"' . ($Fase == 'GIRADO' ? ' selected' : '') . '>G</option>
                                <option value="PAGADO"' . ($Fase == 'PENDIENTE' ? ' selected' : '') . '>P</option>
                            </select>
                        </td>
                        <td>
                            <select name="estado">
                                <option value="P"' . ($Estado == 'P' ? ' selected' : '') . '>P</option>
                                <option value="N"' . ($Estado == 'N' ? ' selected' : '') . '>N</option>
                                <option value="T"' . ($Estado == 'T' ? ' selected' : '') . '>T</option>
                                <option value="A"' . ($Estado == 'A' ? ' selected' : '') . '>A</option>
                                <option value="R"' . ($Estado == 'R' ? ' selected' : '') . '>R</option>
                                <option value="F"' . ($Estado == 'F' ? ' selected' : '') . '>F</option>
                                <option value="V"' . ($Estado == 'V' ? ' selected' : '') . '>V</option>
                            </select>
                        </td>
                        <td>' . date('d/m/Y') . '</td>
                        <td>S/ ' . number_format($MontoAdeudo, 2) . '</td>
                        <td>
                            <input type="hidden" name="idOC" value="' . $idOC . '">
                            <input type="hidden" name="currentFase" value="' . $Fase . '">
                            <button type="submit" name="update" class="btn btn-secondary btn-raised btn-xs">
                                Actualizar
                                <i class="zmdi zmdi-refresh"></i>
                            </button>
                        </td>
                        <td>
                            <a href="../src/controller/Cpdf.php?idOC=' . $idOC . '" class="btn btn-warning btn-raised btn-xs" target="_blank">
                                Ver
                                <i class="zmdi zmdi-file"></i>
                            </a>
                        </td>
                    </form>
                </tr>';
            }
        }
        else{
            $_SESSION ['mensaje'] = "<script>alert('no se encontraron ordenes de compra disponibles.');</script>";
        }
    }
}
$obj_modificar = new ModificarC();

// unset($_SESSION['mostrar']);
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['update'])){
        $obj_modificar->validar_up();
        $obj_modificar->mostrar_oc();
    }
    if(isset($_POST['filtrar'])){
        $obj_modificar->filtrador();
    }
}
else{
    $obj_modificar->mostrar_oc();
}

$_SESSION['mostrar'] = 'mostrar';
header('location: ../../public/index.php');
session_write_close();

exit();

?>