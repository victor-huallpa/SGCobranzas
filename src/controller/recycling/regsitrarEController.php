<?php
require_once "../model/registrarEModel.php";
session_start();
class registrarEC{
    //propiedad
    private $objRegistrarEM;
    private $datosE;
    function __construct(){
        $this->objRegistrarEM = new regsitrarEntidadM();
        $this->datosE = [$_POST['nombreE'], $_POST['direccion'], $_POST['rucE'], $_POST['nombreJA'], $_POST['apellidoJA'], $_POST['celular']];
    }
    public function validardatosE(){
        if(!empty($this->datosE[0]) && !empty($this->datosE[1]) && !empty($this->datosE[2]) && !empty($this->datosE[3]) && !empty($this->datosE[4]) && !empty($this->datosE[5])){
            print_r($this->datosE);
            if($this->varificarE($this->datosE[2])){
                $_SESSION['datosE'] = $_POST;
                $_SESSION ['crearE'] = "<script>alert('esta entidad ya existe');</script>";
                header('location: ../view/user/.php');
            }else{
                $datosJA = [$this->datosE[3],$this->datosE[4],$this->datosE[5]];
                $fila = $this->validarJA($datosJA);
                if($fila === 'insertar'){
                    $fila = $this->insertarJA($datosJA);
                    if($fila){
                        $datosE = [$this->datosE[0],$this->datosE[1],$this->datosE[2], $fila];
                        $this->insertarE($datosE);
                    }else{
                        $_SESSION ['crearE'] = "<script>alert('no se logor ingresar datos de jefe almacen');</script>";
                        header('location: ../view/user/registroOC.php');               
                    }
                }
                else{
                    $_SESSION ['crearE'] = "<script>alert('existe jefe alamcen cambia a otro jefe de almacen.');</script>";
                    $datosE = [$this->datosE[0],$this->datosE[1],$this->datosE[2],$fila];
                    $this->insertarE($datosE);
                    header('location: ../view/user/registroOC.php');
                }
            }
        }else{
            $_SESSION['datosE'] = $_POST;
            $_SESSION ['crearE'] = "<script>alert('llenar todos los campos para crear entidad.');</script>";
            header('location: ../view/user/registroOC.php');
        }
    }

    //validar jefe almacen
    private function validarJA($datosJA){
        $fila = $this->objRegistrarEM->seleccionarJA($datosJA);
        return $fila ? $fila['IdJefesAlmacen'] : 'insertar';
    }
    //almacenar feje de almacen
    private function insertarJA($datosJA){
        foreach ($datosJA as $key => $value) {
            if (is_string($value)) {
                $datosJA[$key] = strtoupper($value);
            }
        }  
        $fila = $this->objRegistrarEM->insertarJA($datosJA);
        return $fila === 1 ? $this->validarJA($datosJA) : false;
    }
    //existe entidad 
    private function varificarE($datoE){
        $fila = $this->objRegistrarEM->seleccionarRuc($datoE);
        return $fila ? true : false;
    }
    // insertar enitdad 
    private function insertarE($datosE){
        foreach ($datosE as $key => $value) {
            if (is_string($value)) {
                $datosE[$key] = strtoupper($value);
            }
        }
        $fila = $this->objRegistrarEM->insertarE($datosE);
        if($fila == 1){
            $_SESSION ['crearE'] = "<script>alert('Se agrego correctamente la entidad');</script>";
            unset($_SESSION['datosE']);
            header('location: ../view/user/registroOC.php');
        }else{
            $_SESSION ['crearE'] = "<script>alert('algo ocurrio al intenttar insertar datos de enitdad.');</script>";
            header('location: ../view/user/registroOC.php');
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $objRegistrarE = new registrarEC();
        $objRegistrarE->validardatosE();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>