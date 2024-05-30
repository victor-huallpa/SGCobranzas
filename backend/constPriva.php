<?php
// Clase padre Auto
class Auto {
    // Atributos protegidos
    protected $marca;
    protected $modelo;
    protected $color;

    // Constructor protegido
    protected function __construct($marca, $modelo, $color) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->color = $color;
    }

    // Método público para crear instancias (factory method)
    public static function crearAuto($marca, $modelo, $color) {
        return new static($marca, $modelo, $color);
    }

    // Métodos públicos
    public function obtenerDetalles() {
        return "Marca: {$this->marca}, Modelo: {$this->modelo}, Color: {$this->color}";
    }

    // Método protegido
    protected function revisarMotor() {
        return "Revisando el motor.";
    }

    // Método privado
    private function metodoPrivado() {
        return "Este es un método privado.";
    }
}


// Clase hija Bus
class Bus extends Auto {
    // Atributo adicional
    protected $numeroAsientos;

    // Constructor
    public function __construct($marca, $modelo, $color, $numeroAsientos) {
        parent::__construct($marca, $modelo, $color);
        $this->numeroAsientos = $numeroAsientos;
    }

    // Método público específico para Bus
    public function obtenerNumeroAsientos() {
        return $this->numeroAsientos;
    }

    // Método público que llama a un método protegido de la clase padre
    public function revisarMotorBus() {
        return $this->revisarMotor();
    }
}

// Clase hija Trailer
class Trailer extends Auto {
    // Atributo adicional
    protected $longitud;

    // Constructor
    public function __construct($marca, $modelo, $color, $longitud) {
        parent::__construct($marca, $modelo, $color);
        $this->longitud = $longitud;
    }

    // Método público específico para Trailer
    public function obtenerLongitud() {
        return $this->longitud;
    }
}

// Clase hija Camion
class Camion extends Auto {
    // Atributo adicional
    protected $cargaMaxima;

    // Constructor
    public function __construct($marca, $modelo, $color, $cargaMaxima) {
        parent::__construct($marca, $modelo, $color);
        $this->cargaMaxima = $cargaMaxima;
    }

    // Método público específico para Camion
    public function obtenerCargaMaxima() {
        return $this->cargaMaxima;
    }
}

// Ejemplo de uso
$bus = new Bus("Mercedes", "Sprinter", "Azul", 30);
$trailer = new Trailer("Scania", "R500", "Rojo", 15);
$camion = new Camion("Volvo", "FH16", "Verde", 5000);

// Muestra de detalles
echo $bus->obtenerDetalles() . "\n";
echo "Número de Asientos: " . $bus->obtenerNumeroAsientos() . "\n";
echo $bus->revisarMotorBus() . "\n\n";

echo $trailer->obtenerDetalles() . "\n";
echo "Longitud: " . $trailer->obtenerLongitud() . " metros\n\n";

echo $camion->obtenerDetalles() . "\n";
echo "Carga Máxima: " . $camion->obtenerCargaMaxima() . " kg\n";
?>