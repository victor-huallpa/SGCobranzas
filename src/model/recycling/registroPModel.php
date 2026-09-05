<?php
require_once '../../config/dataBase.php';

class RegistroProveedorM{
    //propiedades
    private $objconnection;
    private $consulta;
    function __construct(){
        $this->objconnection = dataBase::startConection()->showConection();
    }
    //seleccionar entidad
    public function seleccionEntidad($datosEntidad){
        try{
            // print_r($datosJefeA);
            $sql = "SELECT IdProveedor, RUC FROM Proveedores WHERE RUC = :ruc;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':ruc', $datosEntidad, PDO::PARAM_INT);

            $this->consulta->execute();
            $fila = $this->consulta->rowCount();
            return $fila;
            // echo 'se selecciono correctamente a LA ENTIDAD';
        }catch(PDOException $e){
            echo 'error al seleccionar datos del proveedor '.$e->getMessage();
        }
    }
    //funcion insertar datos proveedor
    public function insertarProveedor($datosProveedor){
        try{
            $sql = "INSERT INTO Proveedores VALUES (NULL, :empresa, :ruc, :direccion);";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':empresa', $datosProveedor[0]);
            $this->consulta->bindParam(':ruc', $datosProveedor[1], PDO::PARAM_INT);
            $this->consulta->bindParam(':direccion', $datosProveedor[2]);

            $this->consulta->execute();
            $fila = $this->consulta->rowCount();
            return $fila;
            // echo 'se inserto datos de orden de compra';
        }catch(PDOException $e){
            echo 'falla al insertar proveedor: '.$e->getMessage();
        }catch (Exception $e) {
            echo 'Falla al insertar 1 proveedor: ' . $e->getMessage();
        }
    }
}
?>