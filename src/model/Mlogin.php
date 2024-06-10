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
            Usuarios u
        ON
            p.IdPersona = u.IdPersona
        WHERE
            u.Usuario = :usuario
            AND
            u.Contrasenia = :contrasenia;
        ";
            $consulta = $this->connection->prepare($sql);
            // $consulta->bindParam(':usuario',$datos[0]);
            // $consulta->bindParam(':contrasenia',$datos[1]);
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
$datos = ['mariag','password123'];
$obj_login = new LoginM();
$datos_devueltos = $obj_login->consultaUtwo($datos);
print_r($datos_devueltos);
echo ($datos_devueltos[8]);