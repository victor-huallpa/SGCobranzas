<?php
include_once __DIR__ . "/../../config/dataBase.php";

class ProveedoresM {
    private $connection;

    public function __construct() {
        $this->connection = dataBase::startConection()->showConection();
    }

    public function listarProveedores() {
        try {
            $sql = "SELECT IdProveedor, Empresa, RUC, Direccion FROM Proveedores";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al listar proveedores: " . $e->getMessage());
            return false;
        }
    }

    public function insertarProveedor($datos) {
        try {
            $sql = "INSERT INTO Proveedores (Empresa, RUC, Direccion) VALUES (:empresa, :ruc, :direccion)";
            $stmt = $this->connection->prepare($sql);
            $stmt->bindParam(':empresa', $datos['empresa']);
            $stmt->bindParam(':ruc', $datos['ruc'], PDO::PARAM_INT);
            $stmt->bindParam(':direccion', $datos['direccion']);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar proveedor: " . $e->getMessage());
            return false;
        }
    }

    public function actualizarProveedor($idProveedor, $datos) {
        try {
            $sql = "UPDATE Proveedores SET Empresa = :empresa, RUC = :ruc, Direccion = :direccion WHERE IdProveedor = :idProveedor";
            $stmt = $this->connection->prepare($sql);
            $stmt->bindParam(':empresa', $datos['empresa']);
            $stmt->bindParam(':ruc', $datos['ruc'], PDO::PARAM_INT);
            $stmt->bindParam(':direccion', $datos['direccion']);
            $stmt->bindParam(':idProveedor', $idProveedor, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar proveedor: " . $e->getMessage());
            return false;
        }
    }
}
