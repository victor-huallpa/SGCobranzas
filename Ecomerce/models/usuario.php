<?php
include_once 'conexion.php';

class Usuario{
    var $objetos;

    public function __construct()
    {
        $bd = new Conexion();
        $this->acceso = $bd->pdo;
    }
    function logearse($user, $pass){
        $sql = "SELECT * FROM usuario
                -- JOIN `tipo-usuario` ON id_tipo = `tipo-usuario`.id
                WHERE user = :user AND pass = :pass";
        $query = $this->acceso->prepare($sql);
        $query->execute(array(':user'=>$user, ':pass'=>$pass));
        $this->objetos = $query->fetchAll();
        return $this->objetos;
    }
}