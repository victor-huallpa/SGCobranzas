<?php

// Clase padre Mamifero
class Mamifero {
    // Propiedades privadas
    private $nombre;
    private $tipoAlimentacion;

    // Constructor de la clase
    public function __construct($nombre, $tipoAlimentacion) {
        $this->nombre = $nombre;
        $this->tipoAlimentacion = $tipoAlimentacion;
    }

    // Métodos para obtener propiedades
    public function getNombre() {
        return $this->nombre;
    }

    public function getTipoAlimentacion() {
        return $this->tipoAlimentacion;
    }

    // Método común para moverse
    public function moverse() {
        return "El mamífero se está moviendo.";
    }
}

// Clase hija Acuatico que hereda de Mamifero
class Acuatico extends Mamifero {
    // Propiedad adicional para el tipo de agua
    private $tipoAgua;

    // Constructor de la clase
    public function __construct($nombre, $tipoAlimentacion, $tipoAgua) {
        // Llama al constructor de la clase padre
        parent::__construct($nombre, $tipoAlimentacion);
        $this->tipoAgua = $tipoAgua;
    }

    // Método adicional para obtener el tipo de agua
    public function getTipoAgua() {
        return $this->tipoAgua;
    }

    // Método específico para nadar
    public function nadar() {
        return "El mamífero acuático está nadando.";
    }
}

// Clase hija Terrestre que hereda de Mamifero
class Terrestre extends Mamifero {
    // Propiedad adicional para el tipo de terreno
    private $tipoTerreno;

    // Constructor de la clase
    public function __construct($nombre, $tipoAlimentacion, $tipoTerreno) {
        // Llama al constructor de la clase padre
        parent::__construct($nombre, $tipoAlimentacion);
        $this->tipoTerreno = $tipoTerreno;
    }

    // Método adicional para obtener el tipo de terreno
    public function getTipoTerreno() {
        return $this->tipoTerreno;
    }

    // Método específico para correr
    public function correr() {
        return "El mamífero terrestre está corriendo.";
    }
}

// Clase hija Aereo que hereda de Mamifero
class Aereo extends Mamifero {
    // Propiedad adicional para el tipo de vuelo
    private $tipoVuelo;

    // Constructor de la clase
    public function __construct($nombre, $tipoAlimentacion, $tipoVuelo) {
        // Llama al constructor de la clase padre
        parent::__construct($nombre, $tipoAlimentacion);
        $this->tipoVuelo = $tipoVuelo;
    }

    // Método adicional para obtener el tipo de vuelo
    public function getTipoVuelo() {
        return $this->tipoVuelo;
    }

    // Método específico para volar
    public function volar() {
        return "El mamífero aéreo está volando.";
    }
}

// Ejemplo de uso
$orca = new Acuatico("Orca", "Carne", "Agua salada");
$elefante = new Terrestre("Elefante", "Hiervas", "Tierra");
$murcielago = new Aereo("Murciélago", "Insectos", "Vuelo nocturno");

// Muestra de información sobre los mamíferos
echo $orca->getNombre() . " es un mamífero acuático que se alimenta de " . $orca->getTipoAlimentacion() . "\n";
echo $elefante->getNombre() . " es un mamífero terrestre que se alimenta de " . $elefante->getTipoAlimentacion() . "\n";
echo $murcielago->getNombre() . " es un mamífero aéreo que se alimenta de " . $murcielago->getTipoAlimentacion() . "\n";

// Acciones específicas de cada mamífero
echo $orca->nadar() . "\n";
echo $elefante->correr() . "\n";
echo $murcielago->volar() . "\n";
