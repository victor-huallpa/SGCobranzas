<?php
include_once "../model/Mregistrar_oc.php"; 
session_name('inicio_sesion');
session_start();
//calsse de controller
class registrarC{
    //propiedades
    private $obj_registro_m;
    function __construct()
    {
        $this->obj_registro_m = new registrarM();
    }
    //recepcionar datos de ordenes de compra
    public function recepcionDatos(){
        $campos = [
            'numeroOC', 'montoA', 'expeS', 'numeroG', 'numeroF', 
            'fase', 'estado', 'proveedor', 'fechaI', 'entidad'
        ];
        // Iterar sobre los campos para validar su contenido
        $campos_vacios = [];
        $campos_llenos = [];
        foreach ($campos as $campo) {
            if (isset($_POST[$campo])) {
                if (empty($_POST[$campo])) {
                    $campos_vacios[$campo] = 'Campo vacío.';
                } else {
                    $campos_llenos[$campo] = $_POST[$campo];
                }
            }else{
                $campos_vacios[$campo] = 'Llenar campo.';
                // echo "campo ".$campo." no existe <br>";
            }
        }
        if(isset($campo_vacios) || !empty($campos_vacios)){
            $_SESSION['vacio'] = $campos_vacios;
            $_SESSION['llenos'] = $campos_llenos;
            $_SESSION['llenos']['observacionOC'] = $_POST['observacionOC'];
            print_r($_SESSION['vacio']);
            echo $_SESSION['vacio']['numeroOC'];
            header('location: ../../public/index.php');
            exit();
        }
        elseif(!isset($campo_vacios) || empty($campos_vacios)){
            //preparar datos para insertar
            $pdf = $this->validar_pdf($_FILES["OCpdf"]);
            if($pdf[1]){
                $nombre = [$_POST['proveedor'],$_POST['entidad']];
                $ids = $this->obj_registro_m->seleccionar_ids($nombre);
                if($ids){
                    $fecha_v = date("Y-m-d", strtotime($_POST["fechaI"]."+ 30 days"));
                    $datos = [$_POST, $ids,$fecha_v, $pdf[0]]; 
                    $velidar_insersion = $this->insertar_oc($datos);
                    if(!empty($velidar_insersion)){
                        $id_persona = isset($_SESSION['datos_u']['IdPersona']) ? $_SESSION['datos_u']['IdPersona'] : (isset($_SESSION['datos_u'][0]) ? $_SESSION['datos_u'][0] : 1);
                        $fecha_r = date('Y-m-d');
                        $datos_regsitro = [$velidar_insersion, $id_persona, $fecha_r];
                        $insertacion = $this->obj_registro_m->insertar_registro($datos_regsitro);
                        if(!empty($insertacion)){
                            $_SESSION['mensaje'] = "<script>alert('Registro de orden de compra correcto.')</script>";
                            header('location: ../../public/index.php');
                            exit();
                        }else{
                            $_SESSION['mensaje'] = "<script>alert('Algo salio mal en el registro de auditoría.')</script>";
                            header('location: ../../public/index.php');
                            exit();
                        }
                    }
                    else{
                        $_SESSION['vacio'] = $campos_vacios;
                        $_SESSION['llenos'] = $campos_llenos;
                        $_SESSION['llenos']['observacionOC'] = $_POST['observacionOC'];
                        $_SESSION['mensaje'] = "<script>alert('Error al insertar la orden de compra en la base de datos.')</script>";
                        header('location: ../../public/index.php');
                        exit();
                    }
                }else{
                    $_SESSION['vacio'] = $campos_vacios;
                    $_SESSION['llenos'] = $campos_llenos;
                    $_SESSION['llenos']['observacionOC'] = $_POST['observacionOC'];
                    $_SESSION['mensaje'] = "<script>alert('Lo siento la entidad que intenta ingresar no existe, agregela!.')</script>";
                    echo $_SESSION['mensaje'];
                    header('location: ../../public/index.php');
                    exit();
                }
            }else{
                $_SESSION['vacio'] = $campos_vacios;
                $_SESSION['llenos'] = $campos_llenos;
                $_SESSION['llenos']['observacionOC'] = $_POST['observacionOC'];
                $_SESSION['mensaje'] = "<script>alert('El documento que intenta ingresar no es un pdf o esta dañado, intente de nuevo.')</script>";
                echo $_SESSION['mensaje'];
                header('location: ../../public/index.php');
                exit();
            }
            // print_r($campos_llenos);
        }
    }
    //validar datos a insertar
    private function insertar_oc($datos){
        $insertar = $this->obj_registro_m->insertarOC($datos);
        return $insertar;
    }
    //validar pdf para insertar
    private function validar_pdf($pdf){
        // Verifica si el archivo existe
        if (!file_exists($pdf['tmp_name'])) {
            $_SESSION ['mensaje'] = "<script>alert('archivo pdf no existe');</script>";
            header('location: ../../public/index.php');
            exit();
        }
        // Obtiene el tipo MIME del archivo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mimeType = finfo_file($finfo, $pdf['tmp_name']);
            finfo_close($finfo);
        } else {
            $_SESSION ['mensaje'] = "<script>alert('No se pudo determinar el tipo MIME del archivo.');</script>";
            header('location: ../../public/index.php');
            exit();
        }
        // Verifica si el archivo es un PDF
        if ($mimeType !== 'application/pdf') {
            $_SESSION ['mensaje'] = "<script>alert('El archivo no es un PDF.');</script>";
            header('location: ../../public/index.php');
            exit();
        }
        // Obtiene el contenido del archivo
        $contenidoPDF = file_get_contents($pdf['tmp_name']);
        $datos = [$contenidoPDF, true];
        return $datos;
    }

//mostar datos de opcines de entidades y proveedores.
    public function mostrar_opciones(){
        $resultado = $this->obj_registro_m->opciones_nombre();
        $proveedores = [];
        $entidades = [];
        if ($resultado) {
            foreach ($resultado as $fila) {
                if ($fila['Tipo'] == 'Proveedor') {
                    $proveedores[] = $fila['Nombre'];
                } elseif ($fila['Tipo'] == 'Entidad') {
                    $entidades[] = $fila['Nombre'];
                }
            }
        }
        $_SESSION['nombre']['proveedor'] = $proveedores;
        $_SESSION['nombre']['entidad'] = $entidades;
        
        // print_r($_SESSION['nombre']['entidad'] );
    }
}
$obj_registro_c = new registrarC();
$obj_registro_c->mostrar_opciones();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
// $obj_registro_c = new registrarC();
$obj_registro_c->recepcionDatos();
$_SESSION['usuario'];
}
$_SESSION['mostrar_r'] = 'mostrar_r';
header('location: ../../public/index.php');
session_write_close();
exit();