<?php
//clase modelo
class RegistrarM{
    //propiedades
    private $connection;

    function __construct()
    {
        $this->connection = dataBase::startConection()->showConection();
    }
    //traer los IDs de entidad y proveedor
    public function seleccionar_ids($nombres){
        try{
            echo 'encontramos datos';
            $sql = "SELECT e.idEntidad, p.IdProveedor FROM Entidades e JOIN Proveedores p  WHERE e.Entidad = :entidad AND p.Empresa = :proveedor ;";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':entidad', $nombres[1], PDO::PARAM_STR);
            $consulta->bindParam(':proveedor', $nombres[0], PDO::PARAM_STR);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de reportes a mostrar: '.$e->getMessage();
        }
    }
        //insertar datos a orden de compra
        public function insertarOC ($datosOC){
            try{
                $sql = "INSERT INTO OrdenesCompra VALUES (NULL, :numeroOC, :idEntidad, :Estado, :Fase, :RegistroSIAF, :MontoAdeudo, :GuiaRemision, :Factura, :pdf, :fechaI, :fechV, :idProveedor, :descripcion);";
                $consulta = $this->connection->prepare($sql);
                $consulta->bindParam(':numeroOC', $datosOC[0]['numeroOC'], PDO::PARAM_INT);
                $consulta->bindParam(':idEntidad', $datosOC[2], PDO::PARAM_INT);
                $consulta->bindParam(':Estado', $datosOC[0]['estado']);
                $consulta->bindParam(':Fase', $datosOC[0]['fase']);
                $consulta->bindParam(':RegistroSIAF', $datosOC[0]['expeS']);
                $consulta->bindParam(':MontoAdeudo', $datosOC[0]['montoA']);
                $consulta->bindParam(':GuiaRemision', $datosOC[0]['numeroG']);
                $consulta->bindParam(':Factura', $datosOC[0]['numeroF']);
                $consulta->bindParam(':pdf', $datosOC[2]);
                $consulta->bindParam(':fechaI', $datosOC[0]['fechaI']);
                $consulta->bindParam(':fechV', $datosOC[0]['fechaV']);
                $consulta->bindParam(':idProveedor', $datosOC[1]);
                $consulta->bindParam(':descripcion', $datosOC[0]['observacionOC']);
                $consulta->execute();
    
                $filas = $consulta->rowCount();
                return $filas;
                // echo 'se inserto datos de orden de compra';
            }catch(PDOException $e){
                echo 'falla al insertar orden compra: '.$e->getMessage();
            }catch (Exception $e) {
                echo 'Falla al insertar orden de compras: ' . $e->getMessage();
            }
        }
}
$nombres = ['GRUPO PERUSIS S.A.C', 'MUNICIPALIDAD DISTRITAL DE QUIACA'];
$obj_registro = new RegistrarM();
$obj_registro->seleccionar_ids($nombres);
if($obj_registro){
    echo 'encontramos datos';
}
else{
    echo 'nose encontro nada por el momento';
}