<?php
require_once '../../config/dataBase.php';
class IndexModel{
    //propiedades
    private $objConnection;
    private $consulta;
    function __construct()
    {
        $this->objConnection = dataBase::startConection()->showConection();
    }
    //function traer pdf y fecha de internamiento de OC
    public function seleccionarOC(){
        try{$sql = "SELECT RUC,PDF,FechaInterna,FechaVencimiento FROM OrdenesCompra";
        $this->consulta = $this->objConnection->prepare($sql);
        $this->consulta->execute();
        $filas = $this->consulta->fetchAll(PDO::FETCH_ASSOC);
        return $filas;
        }catch(PDOException $e){
            echo 'traer pdf y fecha de internemiento de orden de compra fue un erro: <br>'.$e;
        }
    }
    // function consultar nombre de entidad mediante el ruc
    public function seleccionarE($rucE){
        try{$sql = "SELECT Entidad FROM Entidades WHERE RUC = :ruc ;";
        $this->consulta = $this->objConnection->prepare($sql);
        $this->consulta->bindParam(':ruc', $rucE, PDO::PARAM_INT);
        $this->consulta->execute();
        $files = $this->consulta->fetch(PDO::FETCH_ASSOC);
        return $files;
        }catch(PDOException $e){
            echo 'algo salio mal a la hora de traer a la entidad: <br>'.$e->getMessage();;
        }
        
    }

    //mostrar ultimo reporte
    public function ultimoReporte(){
        
    }
}
?>