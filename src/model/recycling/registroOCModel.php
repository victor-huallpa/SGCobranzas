<?php
require_once '../../config/dataBase.php';
class registroOCM{
    private $objconnection;
    private $consulta;

    private $datosEP;
    function __construct(){
        $this->objconnection = dataBase::startConection()->showConection();
    }

    //traer id proveedor con select
    public function seleccionarP($datoP){
        try{
            $sql = "SELECT IdProveedor FROM Proveedores WHERE Empresa = :proveedor ;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':proveedor', $datoP);
            $this->consulta->execute();
            $filas = $this->consulta->fetch(PDO::FETCH_ASSOC);
            return $filas;
        }catch(PDOException $e){
            echo 'error: '. $e->getMessage();
        }
    }
    //traer ruc entidad
    public function seleccionarE($datoE){
        try{
            $sql = "SELECT RUC FROM Entidades WHERE Entidad = :nombreE ;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':nombreE', $datoE);
            $this->consulta->execute();
            $filas = $this->consulta->fetch(PDO::FETCH_ASSOC);
            return $filas;
        }catch(PDOException $e){
            echo 'error: '. $e->getMessage();
        }
    }
    //verificamos si existe orden de compra
    public function selccionarOC($datosOC){
        try{
            $sql = "SELECT idOC FROM OrdenesCompra WHERE NumeroOC = :numeroOC AND  RUC = :ruc;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':numeroOC', $datosOC[0], PDO::PARAM_INT);
            $this->consulta->bindParam(':ruc', $datosOC[1], PDO::PARAM_INT);
            $this->consulta->execute();
            $filas = $this->consulta->fetch(PDO::FETCH_ASSOC);
            return $filas;
            // $this->validarExistenciaOC($datosOC);
        }catch(PDOException $e){
            echo 'algo paso con verificar oc: '. $e->getMessage();
        }
    }
    //insertar datos a orden de compra
    public function insertarOC ($datosOC){
        try{
            $sql = "INSERT INTO OrdenesCompra VALUES (NULL, :numeroOC, :ruc, :Estado, :Fase, :RegistroSIAF, :MontoAdeudo, :UnidadEjecutora, :GuiaRemision, :Factura, :pdf, :fechaE, :fechV, :idProveedor, :descripcion);";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':numeroOC', $datosOC[0]['numeroOC'], PDO::PARAM_INT);
            $this->consulta->bindParam(':ruc', $datosOC[2], PDO::PARAM_INT);
            $this->consulta->bindParam(':Estado', $datosOC[0]['estado']);
            $this->consulta->bindParam(':Fase', $datosOC[0]['fase']);
            $this->consulta->bindParam(':RegistroSIAF', $datosOC[0]['expeS']);
            $this->consulta->bindParam(':MontoAdeudo', $datosOC[0]['montoA']);
            $this->consulta->bindParam(':UnidadEjecutora', $datosOC[0]['unidadEje'], PDO::PARAM_INT);
            $this->consulta->bindParam(':GuiaRemision', $datosOC[0]['numeroG']);
            $this->consulta->bindParam(':Factura', $datosOC[0]['numeroF']);
            $this->consulta->bindParam(':pdf', $datosOC[3]);
            $this->consulta->bindParam(':fechaE', $datosOC[0]['fechaI']);
            $this->consulta->bindParam(':fechV', $datosOC[0]['fechaV']);
            $this->consulta->bindParam(':idProveedor', $datosOC[1]);
            $this->consulta->bindParam(':descripcion', $datosOC[0]['observacionOC']);
            $this->consulta->execute();

            $filas = $this->consulta->rowCount();
            return $filas;
            // echo 'se inserto datos de orden de compra';
        }catch(PDOException $e){
            echo 'falla al insertar orden compra: '.$e->getMessage();
        }catch (Exception $e) {
            echo 'Falla al insertar orden de compras: ' . $e->getMessage();
        }
    }

    //mostra proveedore
    public function mostrarP(){
        try{
            $sql = "SELECT Empresa FROM Proveedores;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->execute();
            $this->datosEP[0] = $this->consulta->fetchAll(PDO::FETCH_ASSOC);
            $filas = $this->mostrarE();
            return $filas;
        }catch(PDOException $e){
            echo 'error: '. $e->getMessage();
        }
    }
    //mostrar entidades
    private function mostrarE(){
        try{
            $sql = "SELECT Entidad FROM Entidades;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->execute();
            $this->datosEP[1] = $this->consulta->fetchAll(PDO::FETCH_ASSOC);
            return $this->datosEP;
        }catch(PDOException $e){
            echo 'error: '. $e->getMessage();
        }
    }
    //retornar datos filas y ejecutar
    private function returDatos(){
            $filas = $this->consulta->fetch(PDO::FETCH_ASSOC);
            return $filas;
    }

}

?>