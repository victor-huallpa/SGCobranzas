<?php
require_once '../../config/dataBase.php';
class RegistroOCModel{
    //proedades
    private $coneccion;
    private $objconnection;
    private $idJefeA;
    private $rucEntidad;
    private $idOC;
    private $idProveedor;
    function __construct(){
        $this->objconnection = dataBase::startConection()->showConection();
    }
//JEFES DE ALAMCEN
    //traer datos Jefe almacen
    public function seleccionJefeA($datosJefeA){
        try{
            // print_r($datosJefeA);
            $sql = "SELECT * FROM JefesAlmacen WHERE Nombres = :nombre AND  Apellidos = :apellido AND Celular = :celular;";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':nombre', $datosJefeA[0]);
            $this->coneccion->bindParam(':apellido', $datosJefeA[1]);
            $this->coneccion->bindParam(':celular', $datosJefeA[2]);

            $this->coneccion->execute();
            $this->validarExistenciaJA($datosJefeA);
        }catch(PDOException $e){
            echo 'error al seleccionar datos de feje almacen '.$e->getMessage();
        }
    }
    // verificar existencia de datos de feje de almacen
    private function validarExistenciaJA($datosJefeA){
        $filas = $this->coneccion->fetch(PDO::FETCH_ASSOC);
        if($filas){
            if(isset($filas['IdJefesAlmacen'])){
                $this->idJefeA = $filas['IdJefesAlmacen'];
            }else{
                $this->insertaJefesA($datosJefeA);
                echo 'no se encontro nada ';
            }
        }else{
            $this->insertaJefesA($datosJefeA);
        }
    }
    //insertar datos tabla jefes almacen
    private function insertaJefesA($datosJefeA){
        try{
            $sql = "INSERT INTO JefesAlmacen VALUES (NULL, :nombre, :apellido, :celular);";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':nombre', $datosJefeA[0]);
            $this->coneccion->bindParam(':apellido', $datosJefeA[1]);
            $this->coneccion->bindParam(':celular', $datosJefeA[2]);
            $this->coneccion->execute();

            $filas = $this->coneccion->rowCount();
            if($filas > 0){
                $this->seleccionJefeA($datosJefeA);
            }else{
                echo 'no se inserto nada';
            }
        }catch(PDOException $e){
            echo 'error al insertar datos de feje almacen '.$e->getMessage();
        }
    }
//PROVEEDOR 
    //seleccionar datos de ORDENES  DE COMPRA
    public function seleccionProveedor($datosProveedor){
        try{
            // print_r($datosJefeA);
            $sql = "SELECT IdProveedor FROM Proveedores WHERE Empresa = :empresa AND  RUC = :ruc AND Direccion = :direccion;";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':empresa', $datosProveedor[0]);
            $this->coneccion->bindParam(':ruc', $datosProveedor[1], PDO::PARAM_INT);
            $this->coneccion->bindParam(':direccion', $datosProveedor[2]);
            $this->coneccion->execute();
            $this->validarExistenciaProveedor($datosProveedor);
            // echo 'se selecciono correctamente la OC';
        }catch(PDOException $e){
            echo 'error al seleccionar proveedor '.$e->getMessage();
        }
    }
    //verificar existencia de ORDENES  DE COMPRA
    private function validarExistenciaProveedor($datosProveedor){
        $filas = $this->coneccion->fetch(PDO::FETCH_ASSOC);
        if($filas){
            if(isset($filas['IdProveedor'])){
                $this->idProveedor = $filas['IdProveedor'];
                // echo $this->idProveedor;
                // $datosAlamcen = [];
                // $this->insertarEntidades($datosAlamcen);
            }else{
                // echo 'llegaste lectura';
                // $this->insertarOC($datosOC);
                echo 'no se encontro nada ';
            }
        }else{
            $this->insertarProveedor($datosProveedor);
            // echo 'estas almacenando datos';
        }
    }
    //insertar datos de ORDENES  DE COMPRA
    private function insertarProveedor($datosProveedor){
        try{
            $sql = "INSERT INTO Proveedores VALUES (NULL, :empresa, :ruc, :direccion);";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':empresa', $datosProveedor[0]);
            $this->coneccion->bindParam(':ruc', $datosProveedor[1], PDO::PARAM_INT);
            $this->coneccion->bindParam(':direccion', $datosProveedor[2]);

            $this->coneccion->execute();
            $this->seleccionProveedor($datosProveedor);
            // echo 'se inserto datos de orden de compra';
        }catch(PDOException $e){
            echo 'falla al insertar proveedor: '.$e->getMessage();
        }catch (Exception $e) {
            echo 'Falla al insertar 1 proveedor: ' . $e->getMessage();
        }
    }

//ENTIDAD
    //seleccionar datos de entidad
    public function seleccionEntidad($datosEntidad){
        try{
            // print_r($datosJefeA);
            $sql = "SELECT * FROM Entidades WHERE Entidad = :entidad AND  Direccion = :direccion AND RUC = :ruc;";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':entidad', $datosEntidad[0]);
            $this->coneccion->bindParam(':direccion', $datosEntidad[1]);
            $this->coneccion->bindParam(':ruc', $datosEntidad[2], PDO::PARAM_INT);

            $this->coneccion->execute();
            $this->validarExistenciaE($datosEntidad);
            // echo 'se selecciono correctamente a LA ENTIDAD';
        }catch(PDOException $e){
            echo 'error al seleccionar datos de feje almacen '.$e->getMessage();
        }
    }
    //verificar existencia de entidad
    private function validarExistenciaE($datosEntidad){
        $filas = $this->coneccion->fetch(PDO::FETCH_ASSOC);
        if($filas){
            if(isset($filas['RUC'])){
                $this->rucEntidad = $filas['RUC'];
            }else{
                echo 'no se encontro nada ';
            }
        }else{
            $this->insertarEntidades($datosEntidad);
        }
    }
    //insertar datos de entidad
    private function insertarEntidades($datosEntidad){
        try{
            $sql = "INSERT INTO Entidades VALUES (:entidad, :direccion, :ruc, :idJefeA);";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':entidad', $datosEntidad[0]);
            $this->coneccion->bindParam(':direccion', $datosEntidad[1]);
            $this->coneccion->bindParam(':ruc', $datosEntidad[2], PDO::PARAM_INT);
            $this->coneccion->bindParam(':idJefeA', $this->idJefeA, PDO::PARAM_INT);
            $this->coneccion->execute();
            $this->seleccionEntidad($datosEntidad);
        }catch(PDOException $e){
            echo 'falla al insertar entidad: '.$e->getMessage();
        }catch (Exception $e) {
            echo 'Falla al insertar entidad: ' . $e->getMessage();
        }
    }
//ORDENES DE COMPRA;
    //seleccionar datos de ORDENES  DE COMPRA
    public function seleccionOC($datosOC){
        try{
            // print_r($datosJefeA);
            $sql = "SELECT idOC FROM OrdenesCompra WHERE NumeroOC = :numeroOC AND  RUC = :ruc;";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':numeroOC', $datosOC[0], PDO::PARAM_INT);
            $this->coneccion->bindParam(':ruc', $this->rucEntidad, PDO::PARAM_INT);
            $this->coneccion->execute();
            $this->validarExistenciaOC($datosOC);
            // echo 'se selecciono correctamente la OC';
        }catch(PDOException $e){
            echo 'error al seleccionar datos de OC '.$e->getMessage();
        }
    }
    //verificar existencia de ORDENES  DE COMPRA
    private function validarExistenciaOC($datosOC){
        $filas = $this->coneccion->fetch(PDO::FETCH_ASSOC);
        if($filas){
            if(isset($filas['idOC'])){
                $this->idOC = $filas['idOC'];
                // echo $this->idOC;
                // $datosAlamcen = [];
                // $this->insertarEntidades($datosAlamcen);
            }else{
                // echo 'llegaste lectura';
                // $this->insertarOC($datosOC);
                echo 'no se encontro nada ';
            }
        }else{
            $this->insertarOC($datosOC);
            // echo 'estas almacenando datos';
        }
    }
    //insertar datos de ORDENES  DE COMPRA
    private function insertarOC($datosOC){
        try{
            $sql = "INSERT INTO OrdenesCompra VALUES (NULL, :numeroOC, :ruc, :Estado, :Fase, :RegistroSIAF, :MontoAdeudo, :UnidadEjecutora, :GuiaRemision, :Factura, :pdf, :fechaE, :fechV, :idProveedor);";
            $this->coneccion = $this->objconnection->prepare($sql);
            $this->coneccion->bindParam(':numeroOC', $datosOC[0], PDO::PARAM_INT);
            $this->coneccion->bindParam(':ruc', $this->rucEntidad);
            $this->coneccion->bindParam(':Estado', $datosOC[1]);
            $this->coneccion->bindParam(':Fase', $datosOC[2]);
            $this->coneccion->bindParam(':RegistroSIAF', $datosOC[3]);
            $this->coneccion->bindParam(':MontoAdeudo', $datosOC[4]);
            $this->coneccion->bindParam(':UnidadEjecutora', $datosOC[5], PDO::PARAM_INT);
            $this->coneccion->bindParam(':GuiaRemision', $datosOC[6]);
            $this->coneccion->bindParam(':Factura', $datosOC[7]);
            $this->coneccion->bindParam(':pdf', $datosOC[8]);
            $this->coneccion->bindParam(':fechaE', $datosOC[9]);
            $this->coneccion->bindParam(':fechV', $datosOC[10]);
            $this->coneccion->bindParam(':idProveedor', $this->idProveedor);
            $this->coneccion->execute();
            $this->seleccionOC($datosOC);
            // echo 'se inserto datos de orden de compra';
        }catch(PDOException $e){
            echo 'falla al insertar orden compra: '.$e->getMessage();
        }catch (Exception $e) {
            echo 'Falla al insertar orden de compras: ' . $e->getMessage();
        }
    }
}

//final logica de registrar datos de 
$datosJefeA = ['juancho', 'jerry', '915664652'];
$datosEntidad = ['municipalidad mancora', 'jr lima', 12345678949];

$pdf = file_get_contents('proyecto-de-innovacion-senati.pdf');
$datosOC = [124557, 'compromiso', 'pendiente', 'reg-004564', 123254.65, 12345, 'gia-456', 'fac-124',$pdf,'25/06/25', '26/05/24'];

$datosProveedor = ['grupo perusis', 12345678910, 'jr moquegua 190'];
$objRegistroOCM = new RegistroOCModel();
$objRegistroOCM->seleccionJefeA($datosJefeA);
$objRegistroOCM->seleccionProveedor($datosProveedor);
$objRegistroOCM->seleccionEntidad($datosEntidad);
$objRegistroOCM->seleccionOC($datosOC);
?>