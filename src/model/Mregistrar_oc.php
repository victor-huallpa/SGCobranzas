<?php
include_once __DIR__ . "/../../config/dataBase.php";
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
            $sql = "SELECT e.idEntidad, p.IdProveedor FROM Entidades e JOIN Proveedores p  WHERE e.Entidad = :entidad AND p.Empresa = :proveedor ;";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':entidad', $nombres[1], PDO::PARAM_STR);
            $consulta->bindParam(':proveedor', $nombres[0], PDO::PARAM_STR);
            $consulta->execute();
            $consulta = $consulta->fetch(PDO::FETCH_ASSOC);
            return isset($consulta)?$consulta:false;
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de reportes a mostrar: '.$e->getMessage();
        }
    }
    //consulta de validacion de esxitencia de orden de compra de acuerdo a siaf, factura y guia de remision
    public function validar_orden($datosOC){
        try {
            $sql = "SELECT OC.idOC, OC.NumeroOC, E.Entidad, OC.RegistroSIAF, E.UnidadEjecutora, OC.Fase, OC.Estado, OC.MontoAdeudo
                    FROM OrdenesCompra OC
                    INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
                    WHERE 
                        (:numeroOC IS NULL OR OC.NumeroOC = :numeroOC)
                        AND (:entidad IS NULL OR E.Entidad = :entidad)
                        AND (:fase IS NULL OR OC.Fase = :fase)
                        AND (:estado IS NULL OR OC.Estado = :estado);";
    
            $consulta = $this->connection->prepare($sql);
    
            $consulta->bindValue(':numeroOC', $datosOC[0], PDO::PARAM_INT);
            $consulta->bindValue(':entidad', $datosOC[1], PDO::PARAM_STR);
            $consulta->bindValue(':fase', $datosOC[2], PDO::PARAM_STR);
            $consulta->bindValue(':estado', $datosOC[3], PDO::PARAM_STR);
    
            $consulta->execute();
            $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
            return $resultado ? $resultado : false;
    
        } catch (PDOException $e) {
            echo 'Error en la consulta de reportes: ' . $e->getMessage();
        }
    }
    //insertar datos a orden de compra
    public function insertarOC($datosOC){
        // print_r($datosOC);
        try{
            $sql = "INSERT INTO OrdenesCompra VALUES (NULL, :numeroOC, :idEntidad, :Estado, :Fase, :RegistroSIAF, :MontoAdeudo, :GuiaRemision, :Factura, :pdf, :fechaI, :fechV, :idProveedor, :descripcion);";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':numeroOC', $datosOC[0]['numeroOC'], PDO::PARAM_INT);
            $consulta->bindParam(':idEntidad', $datosOC[1]['idEntidad'], PDO::PARAM_INT);
            $consulta->bindParam(':Estado', $datosOC[0]['estado']);
            $consulta->bindParam(':Fase', $datosOC[0]['fase']);
            $consulta->bindParam(':RegistroSIAF', $datosOC[0]['expeS']);
            $consulta->bindParam(':MontoAdeudo', $datosOC[0]['montoA']);
            $consulta->bindParam(':GuiaRemision', $datosOC[0]['numeroG']);
            $consulta->bindParam(':Factura', $datosOC[0]['numeroF']);
            $consulta->bindParam(':pdf', $datosOC[3]);
            $consulta->bindParam(':fechaI', $datosOC[0]['fechaI']);
            $consulta->bindParam(':fechV', $datosOC[2]);
            $consulta->bindParam(':idProveedor', $datosOC[1]['IdProveedor']);
            $consulta->bindParam(':descripcion', $datosOC[0]['observacionOC']);
            $consulta->execute();
            return $this->connection->lastInsertId();
        }catch(PDOException $e){
            echo 'falla al insertar orden compra: '.$e->getMessage();
        }catch (Exception $e) {
            echo 'Falla al insertar orden de compras: ' . $e->getMessage();
        }
    }

    //traer opciones de nombres de entidades y proveedores
    public function opciones_nombre(){
        try{
            $sql = "SELECT 'Proveedor' AS Tipo, Empresa AS Nombre FROM Proveedores UNION SELECT 'Entidad' AS Tipo, Entidad AS Nombre FROM Entidades;";
            $consulta = $this->connection->prepare($sql);
            $consulta->execute();
            $filas = $consulta->fetchAll(PDO::FETCH_ASSOC);
            return $filas;
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de reportes a mostrar: '.$e->getMessage();
        }
    }
    //validar la existencia de entidad y si no exite lainserta
    public function validar_e($datos_e){
        // echo $datos_e[4]['IdJefesAlmacen'];
        try{
            $sql = "SELECT * FROM Entidades WHERE UnidadEjecutora = :unidad_ejecutora OR RUC = :ruc OR Entidad = :entidad";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':entidad', $datos_e[0]);
            $consulta->bindParam(':unidad_ejecutora', $datos_e[1], PDO::PARAM_INT);
            $consulta->bindParam(':ruc', $datos_e[3], PDO::PARAM_INT);
            $consulta->execute();
            $count = $consulta->rowCount();
            print_r($count);
            if($count === 0){
                $this->insetrar_e($datos_e);
            }
            return $count;
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de validacion de entidad: '.$e->getMessage();
        }
    }
    //insertar entidad a la base de datos.
    public function insetrar_e($datos_e){
        try{
            $sql = "INSERT INTO Entidades (Entidad, UnidadEjecutora, Direccion, RUC, IdJefeAlmacen) VALUES (:entidad, :unidad_ejecutora, :direccion, :ruc, :id_ja);";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':entidad', $datos_e[0]);
            $consulta->bindParam(':unidad_ejecutora', $datos_e[1], PDO::PARAM_INT);
            $consulta->bindParam(':direccion', $datos_e[2]);
            $consulta->bindParam(':ruc', $datos_e[3], PDO::PARAM_INT);
            $consulta->bindParam(':id_ja', $datos_e[4]['IdJefesAlmacen'], PDO::PARAM_INT);
            $consulta->execute();
        }catch(PDOException $e){
            echo 'algo salio mal en la consulta de insertar entidad: '.$e->getMessage();
        }
    }
    //seleccionar id de feje de almacen para insertar despues a la entidad.
    public function seleccionarJA($datosJA){
        try{
            $sql = "SELECT IdJefesAlmacen FROM JefesAlmacen WHERE Nombres = :nombre AND  Apellidos = :apellido AND Celular = :celular;";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':nombre', $datosJA[0]);
            $consulta->bindParam(':apellido', $datosJA[1]);
            $consulta->bindParam(':celular', $datosJA[2]);
            $consulta->execute();
            $count = $consulta->fetch(PDO::FETCH_ASSOC);
            return $count;
        }catch(PDOException $e){
            echo 'error al seleccionar datos de feje almacen '.$e->getMessage();
        }
    }
    //insertar datos de feje de lamacen
    public function insertarJA($datosJA){
        try{
            $sql = "INSERT INTO JefesAlmacen VALUES (NULL, :nombre, :apellido, :celular);";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':nombre', $datosJA[0]);
            $consulta->bindParam(':apellido', $datosJA[1]);
            $consulta->bindParam(':celular', $datosJA[2]);
            $consulta->execute();
            $count = $consulta->rowCount();
            if($count === 1){
                $id_ja = $this->seleccionarJA($datosJA);
                return $id_ja;
            }
            else{
                return false;
            }
        }catch(PDOException $e){
            echo 'error al insertar datos de feje almacen '.$e->getMessage();
        }
    }
    //consultar id_oc en base de datos;
    public function consulta_id_oc($datos_oc){
        try{
            $sql = "SELECT idOC FROM OrdenesCompra WHERE NumeroOC = :numeroOC AND RegistroSIAF = :registroSIAF AND Factura = :factura AND GuiaRemision = guiaRemision";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(':numeroOC', $datos_oc[0]);
            $consulta->bindParam(':RegistroSIAF', $datos_oc[1]);
            $consulta->bindParam(':factura', $datos_oc[2]);
            $consulta->bindParam(':guiaRemision', $datos_oc[2]);
            $consulta->execute();
            $count = $consulta->fetch(PDO::FETCH_ASSOC);
            return $count;
        }catch(PDOException $e){
            echo 'error al seleccionar id_oc'.$e->getMessage();
        }
    }
    // Método para insertar en la tabla OCregistrada
    public function insertar_registro($datos_registro){
        try {
            $sql = "INSERT INTO OCregistrada (`IdPersona`, `idOC`, `FechaRegistro`) VALUES (:idPersona, :idOC, :fechaRegistro)";
            $consulta = $this->connection->prepare($sql);
            
            // Bind de los parámetros
            $consulta->bindParam(':idPersona', $datos_registro[1], PDO::PARAM_INT);
            $consulta->bindParam(':idOC', $datos_registro[0], PDO::PARAM_INT);
            $consulta->bindParam(':fechaRegistro', $datos_registro[2]);

            // Ejecutar la consulta
            $consulta->execute();

            // Retornar el ID del último registro insertado
            return $this->connection->lastInsertId();
        } catch(PDOException $e) {
            echo 'Error al insertar el registro en OCregistrada: ' . $e->getMessage();
            return false;
        }
    }

}
// $nombres = ['GRUPO PERUSIS S.A.C', 'MUNICIPALIDAD DISTRITAL DE QUIACA'];
// $obj_registro = new RegistrarM();
// $datos = $obj_registro->opciones_nombre();
// if($obj_registro){
//     print_r($datos);
// }
// else{
//     echo 'nose encontro nada por el momento';
// }