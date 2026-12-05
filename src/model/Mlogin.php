<?php
include_once __DIR__ . "/../../config/dataBase.php";
class LoginM{
    //parametros
    private $connection;
    //constructor
    function __construct()
    {
        $this->connection = dataBase::startConection()->showConection();
    }

    //cosnulta base de datos de usuario
    public function consultaUtwo($datos){
        try{
            $sql = "SELECT 
            p.IdPersona,
            p.Nombre, 
            p.Apellido, 
            p.DNI, 
            p.Celular, 
            p.Correo, 
            u.Usuario, 
            u.Contrasenia, 
            u.Privilegio,
            u.FechaCreacion
        FROM
            Personal p
        JOIN
            Usuarios u ON p.IdPersona = u.IdPersona
        WHERE
            u.Usuario = :usuario;";

            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':usuario',$datos['usuario']);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_BOTH);
        }catch(PDOException $e){
        	echo "<script>alert('algo salio mal en la consulta')</script>";
        }
    }
}
