<?php
require_once '../model/loginModel.php';
class loginController{
    //propiedades
    public $usuario;
    public $passU;
    private $consulta;

    //mensajes
    public $usuarioM;
    public $passUM;

    function __construct()
    {
        $this->consulta = new LoginModel();   
    }

    //resivir datos usuario
    public function datosUsuario($datos){
        $this->usuario = $datos[0];
        $this->passU = $datos[1];
        $this->dataValidate();
    }
    //validar datos usuario
    private function dataValidate(){
        if(empty($this->usuario) ){
            $this->usuarioM = 'llenar campo usuario';
        }
        if(empty($this->passU)){
            $this->passUM = 'llenar campo contraseña';
        }
        if(isset($this->usuario) && isset($this->passU)){
            $this->consutar();
        }
    }
    //enviardatos usuario consulta
    private function consutar(){
        $datos = [$this->usuario,$this->passU];
        $this->consulta->consultaUser($datos);
        echo $this->consulta.'consulta';
    }
    //dar acceso usuario
}
// $datos  = ['huallpa', '61964479'];


?>