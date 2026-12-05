<?php
//conection database
class dataBase{
    private $servidor;
    private $userDB;
    private $userPass;
    private $nameDB;
    private $conectado;
    
    private static $starConstructor = null;
    
    //constructor singleton
    private function __construct()
    {
        $this->loadEnv();
        $this->servidor = getenv('DB_HOST') ?: 'localhost';
        $this->userDB = getenv('DB_USER') ?: 'root';
        $this->userPass = getenv('DB_PASS') ?: '';
        $this->nameDB = getenv('DB_NAME') ?: 'SGCobranzas';
        $this->conectar();
    }

    private function loadEnv()
    {
        $envPath = __DIR__ . '/../.env';
        if (file_exists($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) {
                    continue;
                }
                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);
                if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                    putenv(sprintf('%s=%s', $name, $value));
                    $_ENV[$name] = $value;
                    $_SERVER[$name] = $value;
                }
            }
        }
    }

    public static function startConection(){
        if(self::$starConstructor === null){
            self::$starConstructor = new self();
        }
        return self::$starConstructor;
    }

    private function conectar(){
        try{
            $dsn = "mysql:host=$this->servidor;dbname=$this->nameDB;charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->conectado = new PDO($dsn, $this->userDB, $this->userPass, $options);
        }catch(PDOException $error){
            error_log('Error de conexión a la base de datos: ' . $error->getMessage());
            throw new Exception('Error de conexión a la base de datos.');
        }
    }

    public function showConection(){
        return $this->conectado;
    }
}
