<?php
include_once __DIR__ . "/../../config/dataBase.php";
class GenerarReporte{
    //propiedades
    private $connection;

    //constructor

    function __construct()
    {
        $this->connection = dataBase::startConection()->showConection();
    } 

    //traer dats de entidad y consto de acuerdo a la fase de la orden de compra.
    public function seleccion_oc_por_fase($fase) {
        try {
            $sql = "SELECT OC.NumeroOC, E.Entidad, OC.MontoAdeudo
                    FROM OrdenesCompra OC
                    INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
                    WHERE OC.Fase = :fase";
            
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':fase', $fase, PDO::PARAM_STR);
            $consulta->execute();
            $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
            return isset($resultado) ? $resultado : false;
        } catch (PDOException $e) {
            echo 'Error en la consulta de órdenes de compra: ' . $e->getMessage();
        }
    }
    //filtrado de ordenes de compra por proveedor y fse:
    public function seleccion_oc_por_fase_proveedor($fase, $proveedor) {
        try {
            $sql = "SELECT OC.NumeroOC, E.Entidad, OC.MontoAdeudo, P.Empresa
                    FROM OrdenesCompra OC
                    INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
                    INNER JOIN Proveedores P ON OC.IdProveedor = P.IdProveedor
                    WHERE OC.Fase = :fase AND P.Empresa = :proveedor";
            
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':fase', $fase, PDO::PARAM_STR);
            $consulta->bindParam(':proveedor', $proveedor, PDO::PARAM_STR);
            $consulta->execute();
            $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
            return isset($resultado) ? $resultado : false;
        } catch (PDOException $e) {
            echo 'Error en la consulta de órdenes de compra: ' . $e->getMessage();
        }
    }
}