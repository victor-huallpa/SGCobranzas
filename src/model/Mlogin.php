<?php
include_once "../../config/dataBase.php";
class LoginM{
    //parametros
    private $connection;
    //constructor
    function __construct()
    {
        $this->connection = dataBase::startConection()->showConection();
    }

    //cosnulta base de datos de usuario
    public function consultaU($datos){
        try{
            $sql = "SELECT Usuario,Privilegio FROM Usuarios WHERE Usuario = :usuario AND Contrasenia = :contrasenia";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':usuario',$datos['usuario']);
            $consulta->bindParam(':contrasenia',$datos['contrasenia']);
            $consulta->execute();
            return $consulta->fetch();
            // print_r($consulta->rowCount());
            // return $consulta->rowCount();
        }catch(PDOException $e){
        	echo "<script>alert('algo salio mal en la consulta')</script>";
        }
    }
}