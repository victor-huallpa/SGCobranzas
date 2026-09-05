<?php
session_start();
require_once "../model/registroPModel.php";
class RegistroPM{
    private $objRegistrarPM;
    private $datosP;
    function __construct()
    {
        $this->objRegistrarPM = new RegistroProveedorM();
        $this->datosP = [$_POST['nombreP'], $_POST['rucP'], $_POST['direccionP']];
    }

    public function validarDatosP(){
        if(!empty($this->datosP[0]) && !empty($this->datosP[1]) && !empty($this->datosP[2])){
            $fila = $this->verificarP($this->datosP[1]);
            if($fila){
                $_SESSION ['crearP'] = "<script>alert('este proveedor ya existe verificar ruc.');</script>";
                $_SESSION['datosP'] = $_POST;
                header('location: ../view/user/registrarProveedorV.php');    
                exit();           
            }else{
                $this->insertarP($this->datosP);
            }
        }else{
            $_SESSION['datosP'] = $_POST;
            $_SESSION ['crearP'] = "<script>alert('Llenar todos los campos de Proveedor.');</script>";
            header('location: ../view/user/registrarProveedorV.php');   
            exit();            
        }

    }
    //verificar si existe proveedor
    private function verificarP($rucP){
        $fila = $this->objRegistrarPM->seleccionEntidad($rucP);
        return $fila === 1? true : false;
    }
    //insertar proveedor
    private function insertarP($datosP){
        foreach($datosP as $key => $value){
            if(is_string($value)){
                $datosP[$key] = strtoupper($value);
            }
        }
        $fila = $this->objRegistrarPM->insertarProveedor($datosP);
        if($fila){
            $_SESSION ['crearP'] = "<script>alert('Proveedor creado correctamente.');</script>";
            $_SESSION['datosP'] = '';
            header('location: ../view/user/registrarProveedorV.php');   
            exit(); 
        }else{
            $_SESSION ['crearP'] = "<script>alert('Error al intentar insertar proveedor.');</script>";
            header('location: ../view/user/registrarProveedorV.php');   
            exit(); 
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proveedroR'])) {
    try {
        $objRegistrarE = new RegistroPM();
        $objRegistrarE->validarDatosP();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>