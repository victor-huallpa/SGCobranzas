<?php
session_name('inicio_sesion');
session_start();
//calsse de controller
class registrarC{
    //propiedades
    private $obj_registro_m;
    function __construct()
    {
        // $this->obj_registro_m = new registrarM();
    }
    //recepcionar datos de ordenes de compra
    public function recepcionDatos(){
        $campos = [
            'numeroOC', 'montoA', 'expeS', 'numeroG', 'numeroF', 
            'fase', 'estado', 'proveedor', 'fechaI', 'entidad', 'OCpdf'
        ];
        // Iterar sobre los campos para validar su contenido
        $campos_vacios = [];
        $campos_llenos = [];
        foreach ($campos as $campo) {
            if (isset($_POST[$campo])) {
                if (empty($_POST[$campo])) {
                    $campos_vacios[$campo] = 'Campo ' . $campo . ' está vacío.';
                } else {
                    $campos_llenos[$campo] = $_POST[$campo];
                }
            }else{
                // $campos_vacios[$campo] = 'Llenar campo.';
                echo "campo ".$campo." no existe <br>";
            }
        }
        if(isset($campo_vacios) || !empty($campos_vacios)){
            echo 'datos vacios ';
            $_SESSION['vacio'] = $campos_vacios;
            $_SESSION['llenos'] = $campos_llenos;
            print_r($_SESSION['vacio']);
            echo $_SESSION['vacio']['numeroOC'];
            header('location: ../../public/index.php');
        }
        elseif(!isset($campo_vacios) || empty($campos_vacios)){
            //preparar datos para insertar
            $pdf = $this->validar_pdf($_POST['OCpdf']);
            if($pdf){
                $nombre = [$_SESSION['proveedor'],$_SESSION['entidad']];
                $ids = $this->obj_registro_m->seleccionar_ids($nombre);
                if($ids){
                    $datos = [$campos_llenos, $ids, $pdf]; 
                    $this->insertar_oc($datos);
                }else{
                    echo 'no se encontro datos al respecto';
                }
            }else{
                echo 'algo salio mal ponte a llorar';
            }
            // print_r($campos_llenos);
        }
    }
    //validar datos a insertar
    private function insertar_oc($datos){
        $this->obj_registro_m->insertarOC($datos);
    }
    //validar pdf para insertar
    private function validar_pdf($pdf){
        // Verifica si el archivo existe
        if (!file_exists($pdf['tmp_name'])) {
            $_SESSION ['crearOC'] = "<script>alert('archivo pdf no existe');</script>";
                throw new Exception("no es un pdf.");
            // header('location: ../view/user/registroOC.php');
        }
        // Obtiene el tipo MIME del archivo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mimeType = finfo_file($finfo, $pdf['tmp_name']);
            finfo_close($finfo);
        } else {
            throw new Exception("No se pudo determinar el tipo MIME del archivo.");
        }
        // Verifica si el archivo es un PDF
        if ($mimeType !== 'application/pdf') {
            throw new Exception("El archivo no es un PDF.");
        }
        // Obtiene el contenido del archivo
        $contenidoPDF = file_get_contents($pdf['tmp_name']);
        $datos = [$contenidoPDF, true];
        return $datos;
    }
}
$obj_registro_c = new registrarC();
$obj_registro_c->recepcionDatos();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // $obj_registro_c = new registrarC();
    $obj_registro_c->recepcionDatos();
}