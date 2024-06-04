<?php
include_once "../../config/dataBase.php";
class PrincipalM{
    //propiedades 
    private $connection;
    //contructor
    function __construct()
    {
        $this->connection = dataBase::startConection()->showConection();
    }
    //consulta de seleccion de ordenes de compra
    public function seleccionOC(){
        try{
            $sql = "SELECT FechaVencimiento,PDF,idEntidad FROM OrdenesCompra;";
            $consulta = $this->connection->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de ordenes de compra: '.$e->getMessage();
        }
    }
    //consultar la existencia de la entidad para mostrar
    public function seleccionarE($entidad){
        try{
            $sql = "SELECT Entidad FROM Entidades WHERE idEntidad = :id_entidad;";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':id_entidad', $entidad,PDO::PARAM_INT);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de ordenes de compra: '.$e->getMessage();
        }
    }
}
