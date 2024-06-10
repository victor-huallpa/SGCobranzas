<?php
include_once "../../config/dataBase.php";
 class ModificarM{
    //propiedades
    private $connection;

    //constructor

    function __construct()
    {
        $this->connection = dataBase::startConection()->showConection();
    } 
    //funcitones consulta

    //consulta leecionionar datso de tabla para mostrar orden de compra
    public function seleccion_oc(){
        try{
            $sql = "SELECT OC.idOC, OC.NumeroOC, E.Entidad, OC.RegistroSIAF, E.UnidadEjecutora, OC.Fase, OC.Estado, OC.MontoAdeudo
            FROM OrdenesCompra OC
            INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
            ";
            $consulta = $this->connection->prepare($sql);
            $consulta->execute();
            $consulta = $consulta->fetchAll(PDO::FETCH_ASSOC);
            return isset($consulta)?$consulta:false;
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de reportes a mostrar: '.$e->getMessage();
        }
    }

// Filtrador de ordenes de compra 
public function filtrador_selecc($datosOC){
    try {
        $sql = "SELECT OC.idOC, OC.NumeroOC, E.Entidad, OC.RegistroSIAF, E.UnidadEjecutora, OC.Fase, OC.Estado, OC.MontoAdeudo
                FROM OrdenesCompra OC
                INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
                WHERE 
                    (:numeroOC IS NULL OR OC.NumeroOC = :numeroOC)
                    AND (:entidad IS NULL OR E.Entidad = :entidad)
                    AND (:fase IS NULL OR OC.Fase = :fase)
                    AND (:estado IS NULL OR OC.Estado = :estado);";

        $consulta = $this->connection->prepare($sql);
        
        $consulta->bindValue(':numeroOC', $datosOC[0], PDO::PARAM_INT);
        $consulta->bindValue(':entidad', $datosOC[1], PDO::PARAM_STR);
        $consulta->bindValue(':fase', $datosOC[2], PDO::PARAM_STR);
        $consulta->bindValue(':estado', $datosOC[3], PDO::PARAM_STR);       // Ejecutar la consulta
        $consulta->execute();

        // Obtener los resultados
        $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
        return $resultado ? $resultado : false;

        } catch(PDOException $e) {
            echo 'Algo salió mal en la consulta de reportes a mostrar: ' . $e->getMessage();
        }
    }
    //actualizar la orden de compra
    public function updateOrder($idOC, $newFase, $newEstado) {
        try {
            $sql = "UPDATE OrdenesCompra SET Fase = :fase, Estado = :estado WHERE idOC = :idOC";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':fase', $newFase);
            $consulta->bindParam(':estado', $newEstado);
            $consulta->bindParam(':idOC', $idOC, PDO::PARAM_INT);
            return $consulta->execute();
            
        } catch (PDOException $e) {
            echo 'Error al actualizar la orden de compra: ' . $e->getMessage();
            return false;
        }
    }
    //mostrar pdf de laorden de compra
    public function pdf_oc($id_oc){
        try {
            $sql = "SELECT E.Entidad, OC.PDF
            FROM OrdenesCompra OC
            INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
            WHERE OC.idOC = :idOC";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':idOC', $id_oc, PDO::PARAM_INT);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo 'Error al actualizar la orden de compra: ' . $e->getMessage();
            return false;
        }
    }
}