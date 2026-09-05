<?php
require_once "../model/registroOCModel.php";
// require_once "registroPController.php";
require_once "regsitrarEController.php";
session_start();
// session_destroy();
class registroOCController{
    //propiedades;
    private $ordenCompra;
    private $objregistroOCM;

    function __construct(){
        $this->objregistroOCM = new registroOCM();
    }
    //validar datos ingresados por el insert
    public function validarOC($datosOC){
        if(!empty($datosOC[0]) && !empty($datosOC[1]) && !empty($datosOC[2]) && !empty($datosOC[3]) && !empty($datosOC[4]) && !empty($datosOC[5]) && !empty($datosOC[6]) && !empty($datosOC[7]) && !empty($datosOC[8]) && !empty($datosOC[9]) && !empty($datosOC[10]) && !empty($datosOC[11])){
            $_SESSION['datosOC'] = $_POST;
            $PDF = $this->validarPDF($_FILES["OCpdf"]); 
            print_r($datosOC);
            $datosOC[9] = $PDF[0];
            if($PDF[1]){
                $idP = $this->importarIDP($datosOC[12]);
                $rucE = $this->importarRUCE($datosOC[11]);
                echo '<br>';
                print_r($idP);
                $verificarEOC = [$datosOC[0], $rucE];
                $existeOC = $this->existeOC($verificarEOC);
                if($existeOC){
                    $OC = [$_POST,$idP, $rucE, $datosOC[9]];
                    $fila = $this->objregistroOCM->insertarOC($OC);
                    $this->validarInsersionOC($fila);
                }else{
                    $_SESSION ['crearOC'] = "<script>alert('lo siento la orden de compra ".$datosOC[0]." ya existe.');</script>";
                    header('location: ../view/user/registroOC.php');
                }
            }else{
                    $_SESSION ['crearOC'] = "<script>alert('El archivo que introduciste no es compatible');</script>";
                    header('location: ../view/user/registroOC.php');
            }
        }else{
            $_SESSION['datosOC'] = $_POST;
            $_SESSION['crearOC'] = "<script>alert('Datos incompletos, llene todods los campos.');</script>";
            header('location: ../view/user/registroOC.php');
        }
    }
    //traer id proveedor
    private function importarIDP($nombreP){
        $filas =  $this->objregistroOCM->seleccionarP($nombreP); //nombreP
        if($filas && isset($filas['IdProveedor'])){
            $idProv = $filas['IdProveedor'];
            return $idProv;
        }else{
            echo 'no se enocntro';
            $_SESSION ['crearOC'] = "<script>alert('no se encontro proveedor.');</script>";
            header('location: ../view/user/registroOCV.php');
        }
    }
    //traer id ruc entidad
    private function importarRUCE($nombreE){
        $filas =  $this->objregistroOCM->seleccionarE($nombreE); //nonbrE
        if($filas && isset($filas['RUC'])){
            $rucE = $filas['RUC'];
            return $rucE;
        }else{
            $_SESSION['crearOC'] = "<script>alert('no se encontro datos entidad');</script>";
            header('location: ../view/user/registroOC.php');
        }
    }
    //validar pdf
    public function validarPDF($archivo){
        // Verifica si el archivo existe
        if (!file_exists($archivo['tmp_name'])) {

            $_SESSION ['crearOC'] = "<script>alert('archivo pdf no existe');</script>";
            throw new Exception("no es un pdf.");
            header('location: ../view/user/registroOC.php');
        }
        // Obtiene el tipo MIME del archivo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mimeType = finfo_file($finfo, $archivo['tmp_name']);
            finfo_close($finfo);
        } else {
            throw new Exception("No se pudo determinar el tipo MIME del archivo.");
        }
        // Verifica si el archivo es un PDF
        if ($mimeType !== 'application/pdf') {
            throw new Exception("El archivo no es un PDF.");
        }
        // Obtiene el contenido del archivo
        $contenidoPDF = file_get_contents($archivo['tmp_name']);
        $datos = [$contenidoPDF, true];
        return $datos;
    }
    //verificar existencia de orden compra
    private function existeOC($datosOC){
        $filas =  $this->objregistroOCM->selccionarOC($datosOC); 
        return $filas ? false: true;
    }
    //insertar orden de compra
    private function validarInsersionOC($fila){
        if($fila){
            $_SESSION ['crearOC'] = "<script>alert('se inserto correctamente la orden de compra');</script>";
            unset($_SESSION['datosOC'] );
            header('location: ../view/user/registroOC.php');
        }else{
            $_SESSION ['crearOC'] = "<script>alert('lo siento hubo un error a la hora de insertar la OC');</script>";
            header('location: ../view/user/registroOC.php');
        }
    }
    //mostrar lista opciones de entidades y proveedores
    public function mostrarOpciones(){
        $filas = $this->objregistroOCM->mostrarP();
        // Obtener solo los nombres de las empresas
        $empresas = array_map(function($empresa) {
            return $empresa['Empresa'];
        }, $filas[0]);

        // Obtener solo los nombres de las entidades
        $entidades = array_map(function($entidad) {
            return $entidad['Entidad'];
        }, $filas[1]);
        $_SESSION['empresas'] = $empresas;
        $_SESSION['entidades'] = $entidades;
        // $_SESSION['mostarD'] = 'mostrarO';
        header('location: ../view/user/registroOC.php');
        // Imprimir los resultados
    }
}
$objregistroOCController = new registroOCController();
if(isset($_SESSION['mostrarD']) && $_SESSION['mostrarD'] == 'mostrarD'){
    $objregistroOCController->mostrarOpciones();
} 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['OCpdf'])) {
    try {
        $fechaV = date("Y-m-d", strtotime($_POST["fechaI"]."+ 30 days")); 
        $PDF = $_FILES["OCpdf"]['name']; 
        $datosOC = [$_POST['numeroOC'], $_POST['montoA'], $_POST['expeS'], $_POST['numeroG'], $_POST['numeroF'],$_POST['unidadEje'], $_POST["fechaI"], $fechaV, $_POST['fase'], $PDF, $_POST["estado"], $_POST["entidad"], $_POST["proveedor"], $_POST['observacionOC']];
        $objregistroOCController->validarOC($datosOC);
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>