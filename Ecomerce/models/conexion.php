<?php
class Conexion{
    private $servidor = "localhost";
    private $bd = "commers";
    private $puerto = 80;
    private $charset = "utf8";
    private $usuario = "vi";
    private $contrasenia = "vech";
    public $pdo = null;
    private $atributos = [PDO::ATTR_CASE=>PDO::CASE_LOWER,PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_ORACLE_NULLS=>PDO::NULL_EMPTY_STRING,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_OBJ];

    function __construct()
    {
        $this->pdo = new PDO("mysql:dbname={$this->bd};host={$this->servidor};port={$this->puerto};charset={$this->charset}",
                            $this->usuario,
                            $this->contrasenia,
                            $this->atributos);
    }
}