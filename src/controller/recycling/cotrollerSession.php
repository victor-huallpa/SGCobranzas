<?php
//sesion de inicio
session_start();
class sessionU{
    //propiedades
    private $sessionU;

    function __construct()
    {
        $this->sessionU = $_SESSION['validar'];
        $this->sessionValidate();
    }
    private function sessionValidate(){
        // echo 'hola validar';
        if(!empty($this->sessionU) && $this->sessionU === 'logion'){
            $_SESSION['validar'] = 'ok';
            $_SESSION ['mensajeSecion'] = "<script>alert('INICIE SESSION POR FAVOR.');</script>";
            header('location: ../view/user/login.php');
            
        }else{
            echo 'que paso';
        }
    }
    //redireccionar a usuario
    private function redireccionU(){

    }
}
//objeto session
$objsession = new sessionU();
?>