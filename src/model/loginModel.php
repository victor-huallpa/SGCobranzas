<?php 
require_once '../../config/dataBase.php';
class LoginModel{
    private $objconnection;
    private $ejecucion;
    private $filas;

    function __construct()
    {
        $this->objconnection = dataBase::startConection()->showConection();
    }
    //login usuario
    public function consultaUser($dataU) {
        // $this->usuario = $dataU[0];
        // $this->contrasenia = $dataU[1];
        try {
            $sql = "SELECT * FROM Usuarios WHERE NombreUsuario = :usuario AND contrasenia = :contrasenia;";
            $this->ejecucion = $this->objconnection->prepare($sql);
            $this->ejecucion->bindParam(':usuario', $dataU[0]);
            $this->ejecucion->bindParam(':contrasenia', $dataU[1]);
            $this->ejecucion->execute();
            $this->filas = $this->ejecucion->rowCount();
            if ($this->filas > 0) {
                $datos = $this->ejecucion->fetchAll(PDO::FETCH_ASSOC);
                $datos = [$datos[0]['NombreUsuario']];
                // return $datos;
                // exit();
            }else{
                echo 'no se encontro nada';
            }
        } catch (PDOException $e) {
            echo 'Hubo un problema en la conexión: ' . $e->getMessage();
        }
    }
}
// $datos  = ['huallpa', '61964479'];
// $objLogin = new LoginModel();
// $objLogin->consultaUser($datos);

?>