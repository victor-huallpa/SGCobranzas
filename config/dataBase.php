<?php
//conection database
class dataBase{
    private $servidor;
    private $userDB;
    private $userPass;
    private $nameDB;
    private $conectado;
    
    private static $starConstructor = null;
    //constructor singleton
     private function __construct()
    {
        $this->servidor='localhost';
        $this->userDB='vi';
        $this->userPass='vech';
        $this->nameDB='SGCobranzas';
        $this->conectar();
    }
    public static function startConection(){
        if(self::$starConstructor === null){
            self::$starConstructor = new self();
        }
        return self::$starConstructor;
    }
    private function conectar(){
        try{
            $this->conectado = new PDO("mysql:host=$this->servidor;dbname=$this->nameDB", $this->userDB, $this->userPass);
            $this->conectado->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->showConection();
            // echo 'conexion establecida';
        }catch(PDOException $error){
            echo 'conexion fallida <br>-'.$error->getMessage();
        }
    }
    public function showConection(){
        return $this->conectado;
    }
}
// $objconnection = conexion::startConection();
