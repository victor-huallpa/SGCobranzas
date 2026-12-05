<?php
include_once __DIR__ . "/../../config/dataBase.php";

class UsuariosM {
    private $connection;

    public function __construct() {
        $this->connection = dataBase::startConection()->showConection();
    }

    // Insertar personal y usuario con contraseña encriptada
    public function insertarUsuario($datosPersona, $datosUsuario) {
        try {
            $this->connection->beginTransaction();

            // 1. Insertar Personal
            $sqlPersonal = "INSERT INTO Personal (Nombre, Apellido, DNI, Celular, Correo) VALUES (:nombre, :apellido, :dni, :celular, :correo)";
            $stmtPersonal = $this->connection->prepare($sqlPersonal);
            $stmtPersonal->bindParam(':nombre', $datosPersona['nombre']);
            $stmtPersonal->bindParam(':apellido', $datosPersona['apellido']);
            $stmtPersonal->bindParam(':dni', $datosPersona['dni'], PDO::PARAM_INT);
            $stmtPersonal->bindParam(':celular', $datosPersona['celular']);
            $stmtPersonal->bindParam(':correo', $datosPersona['correo']);
            $stmtPersonal->execute();

            $idPersona = $this->connection->lastInsertId();

            // Encriptar contraseña con PASSWORD_DEFAULT (más seguro en PHP)
            $hashedPassword = password_hash($datosUsuario['contrasenia'], PASSWORD_DEFAULT);

            // 2. Insertar Usuario
            $sqlUsuario = "INSERT INTO Usuarios (IdPersona, Usuario, Contrasenia, Privilegio, FechaCreacion) VALUES (:idPersona, :usuario, :contrasenia, :privilegio, :fechaCreacion)";
            $stmtUsuario = $this->connection->prepare($sqlUsuario);
            $stmtUsuario->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
            $stmtUsuario->bindParam(':usuario', $datosUsuario['usuario']);
            $stmtUsuario->bindParam(':contrasenia', $hashedPassword);
            $stmtUsuario->bindParam(':privilegio', $datosUsuario['privilegio']);
            $stmtUsuario->bindParam(':fechaCreacion', $datosUsuario['fechaCreacion']);
            $stmtUsuario->execute();

            $this->connection->commit();
            return true;
        } catch (PDOException $e) {
            $this->connection->rollBack();
            error_log("Error al insertar usuario: " . $e->getMessage());
            return false;
        }
    }

    // Actualizar usuario y personal
    public function actualizarUsuario($idPersona, $datosPersona, $datosUsuario) {
        try {
            $this->connection->beginTransaction();

            // 1. Actualizar Personal
            $sqlPersonal = "UPDATE Personal SET Nombre = :nombre, Apellido = :apellido, DNI = :dni, Celular = :celular, Correo = :correo WHERE IdPersona = :idPersona";
            $stmtPersonal = $this->connection->prepare($sqlPersonal);
            $stmtPersonal->bindParam(':nombre', $datosPersona['nombre']);
            $stmtPersonal->bindParam(':apellido', $datosPersona['apellido']);
            $stmtPersonal->bindParam(':dni', $datosPersona['dni'], PDO::PARAM_INT);
            $stmtPersonal->bindParam(':celular', $datosPersona['celular']);
            $stmtPersonal->bindParam(':correo', $datosPersona['correo']);
            $stmtPersonal->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
            $stmtPersonal->execute();

            // 2. Actualizar Usuario (contraseña opcional)
            if (!empty($datosUsuario['contrasenia'])) {
                $hashedPassword = password_hash($datosUsuario['contrasenia'], PASSWORD_DEFAULT);
                $sqlUsuario = "UPDATE Usuarios SET Usuario = :usuario, Contrasenia = :contrasenia, Privilegio = :privilegio WHERE IdPersona = :idPersona";
                $stmtUsuario = $this->connection->prepare($sqlUsuario);
                $stmtUsuario->bindParam(':usuario', $datosUsuario['usuario']);
                $stmtUsuario->bindParam(':contrasenia', $hashedPassword);
                $stmtUsuario->bindParam(':privilegio', $datosUsuario['privilegio']);
                $stmtUsuario->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
            } else {
                $sqlUsuario = "UPDATE Usuarios SET Usuario = :usuario, Privilegio = :privilegio WHERE IdPersona = :idPersona";
                $stmtUsuario = $this->connection->prepare($sqlUsuario);
                $stmtUsuario->bindParam(':usuario', $datosUsuario['usuario']);
                $stmtUsuario->bindParam(':privilegio', $datosUsuario['privilegio']);
                $stmtUsuario->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
            }
            $stmtUsuario->execute();

            $this->connection->commit();
            return true;
        } catch (PDOException $e) {
            $this->connection->rollBack();
            error_log("Error al actualizar usuario: " . $e->getMessage());
            return false;
        }
    }

    // Deshabilitar usuario (cambiar privilegio a INACTIVO para conservar integridad referencial)
    public function deshabilitarUsuario($idPersona) {
        try {
            $sql = "UPDATE Usuarios SET Privilegio = 'INACTIVO' WHERE IdPersona = :idPersona";
            $stmt = $this->connection->prepare($sql);
            $stmt->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al deshabilitar usuario: " . $e->getMessage());
            return false;
        }
    }

    // Listar usuarios
    public function listarUsuarios() {
        try {
            $sql = "SELECT p.IdPersona, p.Nombre, p.Apellido, p.DNI, p.Celular, p.Correo, u.Usuario, u.Privilegio, u.FechaCreacion 
                    FROM Personal p 
                    JOIN Usuarios u ON p.IdPersona = u.IdPersona";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al listar usuarios: " . $e->getMessage());
            return false;
        }
    }
}
