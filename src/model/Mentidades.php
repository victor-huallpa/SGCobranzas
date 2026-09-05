<?php
include_once __DIR__ . "/../../config/dataBase.php";

class EntidadesM {
    private $connection;

    public function __construct() {
        $this->connection = dataBase::startConection()->showConection();
    }

    public function listarEntidades() {
        try {
            $sql = "SELECT e.idEntidad, e.Entidad, e.UnidadEjecutora, e.Direccion, e.RUC, e.IdJefeAlmacen, 
                           ja.Nombres AS JA_Nombre, ja.Apellidos AS JA_Apellido, ja.Celular AS JA_Celular
                    FROM Entidades e
                    LEFT JOIN JefesAlmacen ja ON e.IdJefeAlmacen = ja.IdJefesAlmacen";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al listar entidades: " . $e->getMessage());
            return false;
        }
    }

    public function actualizarEntidadConJA($idEntidad, $idJefeAlmacen, $datosEntidad, $datosJA) {
        try {
            $this->connection->beginTransaction();

            // 1. Actualizar Entidad
            $sqlEntidad = "UPDATE Entidades SET Entidad = :entidad, UnidadEjecutora = :unidadEjecutora, Direccion = :direccion, RUC = :ruc WHERE idEntidad = :idEntidad";
            $stmtEntidad = $this->connection->prepare($sqlEntidad);
            $stmtEntidad->bindParam(':entidad', $datosEntidad['entidad']);
            $stmtEntidad->bindParam(':unidadEjecutora', $datosEntidad['unidadEjecutora'], PDO::PARAM_INT);
            $stmtEntidad->bindParam(':direccion', $datosEntidad['direccion']);
            $stmtEntidad->bindParam(':ruc', $datosEntidad['ruc'], PDO::PARAM_INT);
            $stmtEntidad->bindParam(':idEntidad', $idEntidad, PDO::PARAM_INT);
            $stmtEntidad->execute();

            // 2. Actualizar Jefe de Almacén si existe
            if (!empty($idJefeAlmacen)) {
                $sqlJA = "UPDATE JefesAlmacen SET Nombres = :nombres, Apellidos = :apellidos, Celular = :celular WHERE IdJefesAlmacen = :idJefeAlmacen";
                $stmtJA = $this->connection->prepare($sqlJA);
                $stmtJA->bindParam(':nombres', $datosJA['nombres']);
                $stmtJA->bindParam(':apellidos', $datosJA['apellidos']);
                $stmtJA->bindParam(':celular', $datosJA['celular']);
                $stmtJA->bindParam(':idJefeAlmacen', $idJefeAlmacen, PDO::PARAM_INT);
                $stmtJA->execute();
            }

            $this->connection->commit();
            return true;
        } catch (PDOException $e) {
            $this->connection->rollBack();
            error_log("Error al actualizar entidad y jefe de almacén: " . $e->getMessage());
            return false;
        }
    }
}
