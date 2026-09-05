<?php
include_once __DIR__ . "/../../config/dataBase.php";
 class ModificarM{
    private $connection;

    function __construct()
    {
        $this->connection = dataBase::startConection()->showConection();
    } 

    public function seleccion_oc(){
        try{
            $sql = "SELECT OC.idOC, OC.NumeroOC, OC.idEntidad, OC.IdProveedor, E.Entidad, OC.RegistroSIAF, E.UnidadEjecutora, OC.Fase, OC.Estado, OC.MontoAdeudo, OC.FechaInterna, OC.FechaVencimiento, OC.GuiaRemision, OC.Factura, OC.Descripcion
            FROM OrdenesCompra OC
            INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
            ";
            $consulta = $this->connection->prepare($sql);
            $consulta->execute();
            $consulta = $consulta->fetchAll(PDO::FETCH_ASSOC);
            return isset($consulta)?$consulta:false;
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de ordenes de compra: '.$e->getMessage();
        }
    }

    public function listarEntidades() {
        try {
            $stmt = $this->connection->prepare("SELECT idEntidad, Entidad FROM Entidades");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function listarProveedores() {
        try {
            $stmt = $this->connection->prepare("SELECT IdProveedor, Empresa FROM Proveedores");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function updateFullOrder($idOC, $datos, $pdfContent = null) {
        try {
            if ($pdfContent !== null) {
                $sql = "UPDATE OrdenesCompra SET 
                        NumeroOC = :numeroOC, 
                        idEntidad = :idEntidad,
                        IdProveedor = :idProveedor,
                        RegistroSIAF = :registroSIAF, 
                        MontoAdeudo = :montoAdeudo, 
                        GuiaRemision = :guiaRemision, 
                        Factura = :factura, 
                        Fase = :fase, 
                        Estado = :estado, 
                        FechaInterna = :fechaInterna,
                        FechaVencimiento = :fechaVencimiento,
                        Descripcion = :descripcion,
                        PDF = :pdf 
                        WHERE idOC = :idOC";
                $consulta = $this->connection->prepare($sql);
                $consulta->bindParam(':pdf', $pdfContent, PDO::PARAM_LOB);
            } else {
                $sql = "UPDATE OrdenesCompra SET 
                        NumeroOC = :numeroOC, 
                        idEntidad = :idEntidad,
                        IdProveedor = :idProveedor,
                        RegistroSIAF = :registroSIAF, 
                        MontoAdeudo = :montoAdeudo, 
                        GuiaRemision = :guiaRemision, 
                        Factura = :factura, 
                        Fase = :fase, 
                        Estado = :estado, 
                        FechaInterna = :fechaInterna,
                        FechaVencimiento = :fechaVencimiento,
                        Descripcion = :descripcion 
                        WHERE idOC = :idOC";
                $consulta = $this->connection->prepare($sql);
            }
            $consulta->bindParam(':numeroOC', $datos['numeroOC'], PDO::PARAM_INT);
            $consulta->bindParam(':idEntidad', $datos['idEntidad'], PDO::PARAM_INT);
            $consulta->bindParam(':idProveedor', $datos['idProveedor'], PDO::PARAM_INT);
            $consulta->bindParam(':registroSIAF', $datos['registroSIAF']);
            $consulta->bindParam(':montoAdeudo', $datos['montoAdeudo']);
            $consulta->bindParam(':guiaRemision', $datos['guiaRemision']);
            $consulta->bindParam(':factura', $datos['factura']);
            $consulta->bindParam(':fase', $datos['fase']);
            $consulta->bindParam(':estado', $datos['estado']);
            $consulta->bindParam(':fechaInterna', $datos['fechaInterna']);
            $consulta->bindParam(':fechaVencimiento', $datos['fechaVencimiento']);
            $consulta->bindParam(':descripcion', $datos['descripcion']);
            $consulta->bindParam(':idOC', $idOC, PDO::PARAM_INT);
            return $consulta->execute();
        } catch (PDOException $e) {
            error_log('Error al actualizar completamente la orden de compra: ' . $e->getMessage());
            return false;
        }
    }
}
