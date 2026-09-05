<?php
include_once __DIR__ . "/../../config/dataBase.php";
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
    //consultar la existencia de la entidad para mostrar orden de compra vencidas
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

    //consusta de reportes existentes
    public function consulta_reportes($fecha_a, $fecha_h){
        try{
            $sql = "SELECT p.Nombre, r.montoAdeudo, r.PDF, r.FechaReporte, r.HoraReporte, r.IdReporte FROM ReportOC r  JOIN Personal p ON r.IdPersona = p.IdPersona  WHERE r.FechaReporte BETWEEN :fecha_ayer AND :fecha_hoy;";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':fecha_ayer', $fecha_a);
            $consulta->bindParam(':fecha_hoy', $fecha_h);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de reportes a mostrar: '.$e->getMessage();
        }
    }
}
