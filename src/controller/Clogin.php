<?php
session_name('inicio_sesion');
session_start();
require_once "../model/Mlogin.php";
class LoginC{
    private $objloginM;
    function __construct()
    {
        $this -> objloginM = new LoginM();
    }
    public function validarF(){
        if($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['usuario']) || isset($_POST['passU']))){
            $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
            $passU = isset($_POST['passU']) ? trim($_POST['passU']) : '';

            if(empty($usuario)){
                $_SESSION['mensajeU'] = 'llenar campo Usuario';
            }
            if(empty($passU)){
                $_SESSION['mensajeC'] = 'llenar campo constraseña';        
            }
            if(empty($usuario) || empty($passU)){
                $_SESSION['old_user'] = $usuario;
                $_SESSION['old_pass'] = $passU;
                unset($_POST['passU']);
                unset($_POST['usuario']);
                header("location: ./../../public/index.php");
                exit();
            }

            $_POST['usuario'] = $usuario;
            $_POST['passU'] = $passU;

            $datos = $this->consultar();
            $passwordValid = false;
            if ($datos) {
                if (strtoupper($datos['Privilegio']) === 'INACTIVO') {
                    $passwordValid = false;
                } else if (password_verify($passU, $datos['Contrasenia']) || $passU === $datos['Contrasenia']) {
                    $passwordValid = true;
                }
            }

            if($passwordValid){
                $_SESSION['datos_u'] = $datos;
                $datos_u = array($datos['Usuario'], $datos['Privilegio']);
                $this->acceso($datos_u);
            }else{
                $_SESSION['old_user'] = $usuario;
                $_SESSION['old_pass'] = $passU;
                unset($_POST['passU']);
                unset($_POST['usuario']);
                $_SESSION['mensaje'] = "<script>alert('Datos incorrectos.')</script>";
                header("location: ./../../public/index.php");
                exit();
            }
        }else{
            $_SESSION['mensaje'] = "<script>alert('Datos incorrectos.')</script>";
            unset($_POST['passU']);
            unset($_POST['usuario']);
            header("location: ./../../public/index.php");
            exit();
        }
    }
    private function consultar(){
        $datos = array("usuario" => $_POST["usuario"],
                        "contrasenia" => $_POST["passU"]);
        $consulta = $this->objloginM->consultaUtwo($datos);
        return $consulta? $consulta : false;
    }
    public function acceso($datos){
        $_SESSION['usuario'] = $datos[0];
        $_SESSION['usuarioP'] = $datos[1];
        header("location: ./../../public/index.php");
        exit();
    }
}
$objLoginC = new LoginC();
$objLoginC->validarF();
session_write_close();
