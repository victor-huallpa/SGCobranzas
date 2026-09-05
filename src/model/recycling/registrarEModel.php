<?php 
require_once '../../config/dataBase.php';
class regsitrarEntidadM{
    //propiedades
    private $objconnection;
    private $consulta;
    function __construct(){
        $this->objconnection = dataBase::startConection()->showConection();
    }

    //verificar RUC de la entidad
    public function seleccionarRuc($rucE){
        try{
            $sql = "SELECT * FROM Entidades WHERE RUC = :ruc;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':ruc', $rucE, PDO::PARAM_INT);

            $this->consulta->execute();  
            $fila = $this->consulta->fetch(PDO::FETCH_ASSOC);
            return $fila;          
        }catch(PDOException $e){
            echo 'fallas en la consulta de ruc de entidad: '.$e->getMessage();
        }
    }
    //insertar datos de entidad
    public function insertarE($daosE){
        $sql = "INSERT INTO Entidades VALUES (:entidad, :direccion, :ruc, :idJefeA);";
        $this->consulta = $this->objconnection->prepare($sql);
        $this->consulta->bindParam(':entidad', $daosE[0]);
        $this->consulta->bindParam(':direccion', $daosE[1]);
        $this->consulta->bindParam(':ruc', $daosE[2], PDO::PARAM_INT);
        $this->consulta->bindParam(':idJefeA', $daosE[3], PDO::PARAM_INT);
        $this->consulta->execute();

        $fila = $this->consulta->rowCount();
        return $fila;
    }
    //verificar feje de almacen de entidad
    public function seleccionarJA($datosJA){
        try{
            $sql = "SELECT IdJefesAlmacen FROM JefesAlmacen WHERE Nombres = :nombre AND  Apellidos = :apellido AND Celular = :celular;";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':nombre', $datosJA[0]);
            $this->consulta->bindParam(':apellido', $datosJA[1]);
            $this->consulta->bindParam(':celular', $datosJA[2]);
            $this->consulta->execute();
            $fila = $this->consulta->fetch(PDO::FETCH_ASSOC);
            return $fila;
        }catch(PDOException $e){
            echo 'error al seleccionar datos de feje almacen '.$e->getMessage();
        }
    }
    //insertar datos de feje de lamacen
    public function insertarJA($datosJA){
        try{
            $sql = "INSERT INTO JefesAlmacen VALUES (NULL, :nombre, :apellido, :celular);";
            $this->consulta = $this->objconnection->prepare($sql);
            $this->consulta->bindParam(':nombre', $datosJA[0]);
            $this->consulta->bindParam(':apellido', $datosJA[1]);
            $this->consulta->bindParam(':celular', $datosJA[2]);
            $this->consulta->execute();

            $filas = $this->consulta->rowCount();
            return $filas;
        }catch(PDOException $e){
            echo 'error al insertar datos de feje almacen '.$e->getMessage();
        }
    }

}
?>