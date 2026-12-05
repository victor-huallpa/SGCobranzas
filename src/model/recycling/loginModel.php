<?php 
require_once '../../config/dataBase.php';
class LoginModel{
    private $objconnection;
    private $ejecucion;
    private $filas;
    //datos
    public $datos;
    function __construct()
    {
        $this->objconnection = dataBase::startConection()->showConection();
    }
    //login usuario
    public function consultaUser($dataU) {
        try {
            $sql = "SELECT * FROM Usuarios WHERE Usuario = :usuario AND Contrasenia = :contrasenia;";
            $this->ejecucion = $this->objconnection->prepare($sql);
            $this->ejecucion->bindParam(':usuario', $dataU[0]);
            $this->ejecucion->bindParam(':contrasenia', $dataU[1]);
            $this->ejecucion->execute();
            $this->filas = $this->ejecucion->rowCount();
            if ($this->filas > 0) {
                $datos = $this->ejecucion->fetchAll(PDO::FETCH_ASSOC);
                $this->datos = [$datos[0]['Usuario'], $datos[0]['Contrasenia']];
            }
        } catch (PDOException $e) {
            echo 'Hubo un problema en la conexión: ' . $e->getMessage();
        }
    }
    //datos de ordenes de compra
}
?>