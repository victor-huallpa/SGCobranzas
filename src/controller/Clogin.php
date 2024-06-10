<?php
session_name('inicio_sesion');
session_start();
require_once "../model/Mlogin.php";
class LoginC{
    //propiedades
    private $objloginM;
    //constructor
    function __construct()
    {
        $this -> objloginM = new LoginM();
    }
    //validar datos del formulario
    public function validarF(){
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario']) || isset($_POST['passU'])){
            if(!isset($_POST['usuario']) || empty($_POST['usuario'])){
                $_SESSION['mensajeU'] = 'llenar campo Usuario';
            }
            if(!isset($_POST['passU']) || empty($_POST['passU'])){
                $_SESSION['mensajeC'] = 'llenar campo constraseña';        
            }
            if(empty($_POST['passU']) || empty($_POST['usuario'])){
                $_SESSION['usuario']['user'] = $_POST['usuario'];
                $_SESSION['usuario']['pass'] = $_POST['passU'];
                unset($_POST['passU']);
                unset($_POST['usuario']);
                header("location: ../views/view/login1.php");
                exit();
            }
            if(preg_match('/^[a-zA-Z0-9.]+$/', $_POST['usuario']) &&
               preg_match('/^[a-zA-Z0-9@-]+$/', $_POST['passU']) &&
               isset($_POST['usuario']) && isset($_POST['passU'])){
                    $datos = $this->consultar();
                    if($datos){
                        $_SESSION['datos_u'] = $datos;
                        $datos_u = array($datos['Usuario'], $datos['Privilegio']);
                        $this->acceso($datos_u);
                    }else{
                        $_SESSION['usuario']['user'] = $_POST['usuario'];
                        $_SESSION['usuario']['pass'] = $_POST['passU'];
                        unset($_POST['passU']);
                        unset($_POST['usuario']);
                        $_SESSION['mensaje'] = "<script>alert('datos incorrectos.')</script>";
                        header("location: ../views/view/login1.php");
                        exit();
                    }
            }else{
                $_SESSION['usuario']['user'] = $_POST['usuario'];
                $_SESSION['usuario']['pass'] = $_POST['passU'];
                unset($_POST['passU']);
                unset($_POST['usuario']);
                $_SESSION['mensaje'] = "<script>alert('datos incorrectos.')</script>";
                header("location: ../views/view/login1.php");
                exit();
            }
        }else{
            $_SESSION['mensaje'] = "<script>alert('datos incorrectos.')</script>";
            unset($_POST['passU']);
            unset($_POST['usuario']);
            header("location: ../views/view/login1.php");
            exit();
        }
    }
    //consultar si existe el usuario en la base de datos
    private function consultar(){
        $datos = array("usuario" => $_POST["usuario"],
                        "contrasenia" => $_POST["passU"]);
        $consulta = $this->objloginM->consultaUtwo($datos);
        return $consulta? $consulta : false;
    }
    //dar acceso al usuario a contenido
    public function acceso($datos){
        $_SESSION['usuario'] = $datos[0];
        $_SESSION['usuarioP'] = $datos[1];
        header("location: /SGCobranzas/public/index.php");
        header("location: /SGCobranzas/src/controller/Cregistrar_oc.php");
        exit();
    }
}
$objLoginC = new LoginC();
$objLoginC->validarF();
session_write_close();
