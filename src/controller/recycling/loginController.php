<?php
require_once '../model/loginModel.php';
session_start();

class loginController {
    // Propiedades
    public $usuario;
    public $passU;
    private $consulta;

    // Mensajes
    private $errores;
    function __construct() {
        $this->consulta = new LoginModel();   
    }

    // Recibir datos usuario
    public function datosUsuario($datos) {
        if (count($datos) >= 2) {
            $this->usuario = $datos[0];
            $this->passU = $datos[1];
            // print_r($this->usuario);
            $this->dataValidate();
        } else {
            echo 'Datos de usuario incompletos';
            return;
        }
    }
    
    // Validar datos usuario
    private function dataValidate() {
        if (empty($this->usuario)) {
            $this->errores['usuarioU'] = ': llenar campo usuario';
        }
        if (empty($this->passU)) {
            $this->errores['passU'] = ': llenar campo contraseña ';
        }
        if (!empty($this->errores)){
            $_SESSION['errores'] = $this->errores;
            header("Location: ../view/user/login.php");
            exit();
        }
        if (!empty($this->usuario) && !empty($this->passU) && empty($this->errores)) {
            $this->consultar();
            $this->comporvarU(); 
            // echo 'hola';
        }
    }
    // Enviar datos usuario consulta
    private function consultar() { // Corrige el error tipográfico
        $datos = [$this->usuario, $this->passU];
        $this->consulta->consultaUser($datos);
    }
    // Dar acceso usuario
    private function comporvarU(){
        $this->consulta = $this->consulta->datos;
        if($this->usuario === $this->consulta[0] && $this->passU === $this->consulta[1]){
            // print_r($this->consulta);
            $_SESSION['usuarioL'] = $this->consulta[0];
            echo $this->consulta[0];
            // echo $_SESSION['usuarioL'];
            header('location: /SGCobranzas/public/index.php');
        }else{
            $_SESSION['mensaje'] = "imprimir";
            header('location:../view/user/login.php');
            exit();
        }
    }
}

$objlogin = new loginController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnIniciar']) && $_POST['btnIniciar'] !== '') {
    $datos = [$_POST['usuario'], $_POST['passU']];
    // print_r($datos);
    $objlogin->datosUsuario($datos);
} else {
    echo 'donde estas';
}
?>
