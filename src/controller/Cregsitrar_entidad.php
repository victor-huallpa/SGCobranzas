<?php
include_once "../model/Mregistrar_oc.php";
session_name('inicio_sesion');
session_start();
class Registrar_E{
    private $obj_regsitro_oc;
    function __construct()
    {
        $this->obj_regsitro_oc = new registrarM();
    }
    //validar datos y preparar para insertar datos de entidad
    public function datos_entidad(){
        $campos = [
            'nombreE',
            'unidadEje',
            'rucE',
            'direccion',
            'nombreJA',
            'apellidoJA',
            'celular'
        ];
        $campos_vacios = [];
        $campos_llenos = [];
        // Verificar si los datos ingresados están vacíos
        foreach ($campos as $campo) {
            if (isset($_POST[$campo])) {
                if (empty($_POST[$campo])) {
                    $campos_vacios[$campo] = 'Campo está vacío.';
                } else {
                    $campos_llenos[$campo] = $_POST[$campo];
                }
            }else{
                $campos_vacios[$campo] = 'Llenar campo.';
                // echo "campo ".$campo." no existe <br>";
            }
        }
        if(isset($campo_vacios) || !empty($campos_vacios)){
            $_SESSION['vacioe'] = $campos_vacios;
            $_SESSION['llenose'] = $campos_llenos;
            // print_r($_SESSION['vacio']);
            // echo $_SESSION['vacio']['numeroOC'];
            // header('location: ../../public/index.php');
            // exit();
        }
        elseif(!isset($campo_vacios) || empty($campos_vacios)){
            $datos_ja = [$_POST['nombreJA'], $_POST['apellidoJA'], $_POST['celular']];
            $id_ja = $this->insertarJA($datos_ja);
            // print_r( $id_ja);
            $datos_entidad = [$_POST['nombreE'],$_POST['unidadEje'],$_POST['direccion'],$_POST['rucE'],$id_ja];
            print_r($datos_entidad);
            $this->insertarE($datos_entidad);
        }
    }
    //insertar datos de jefe de almacen para la enitdad.
    private function insertarJA($datosJA){
        foreach ($datosJA as $key => $value) {
            if (is_string($value)) {
                $datosJA[$key] = strtoupper($value);
            }
        }
        $consulta_ex = $this-> obj_regsitro_oc->seleccionarJA($datosJA);
        if(!empty($consulta_ex)){
            // print_r($consulta_ex);
            return $consulta_ex;
            $_SESSION ['mensaje'] = "<script>alert('El jefe de almacen ya existe.');</script>";
            header('location: ../../public/index.php');
            exit();
        }else{
            $id_jefe = $this->obj_regsitro_oc->insertarJA($datosJA);
            if(isset($id_jefe)){
                return $id_jefe;
            }else{
                $_SESSION ['mensaje'] = "<script>alert('Verifique los datos de jefe de almacen.');</script>";
                // header('location: ../../public/index.php');
                // exit();
            }
        }

    }
    // insertar enitdad 
    private function insertarE($datosE){
        foreach ($datosE as $key => $value) {
            if (is_string($value)) {
                $datosE[$key] = strtoupper($value);
            }
        }
        $fila = $this->obj_regsitro_oc->validar_e($datosE);
        if($fila === 0){
            $_SESSION ['mensaje'] = "<script>alert('Se agrego satifactoriamente la entidad.');</script>";
            // unset($_SESSION['datosE']);
            // header('location: ../../public/index.php');
            // exit();
        }else{
            $_SESSION ['mensaje'] = "<script>alert('La entidad ya existe verifique los datos ingresado(ruc, nombre de entidad, o unidad ejecutora).');</script>";
            // header('location: ../../public/index.php');
            // exit();
        }
    }
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $obj_regsitrar = new Registrar_E();
    $obj_regsitrar->datos_entidad();
}
echo $_SESSION['mensaje'];

// print_r($_POST);
session_write_close();
header('location: ../../public/index.php');
exit();
