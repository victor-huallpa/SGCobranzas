<?php
class ClasificadorPersona {
    private $nombre;
    private $apellido;
    public $ocupacion;

    public function __construct($nombre, $apellido, $ocupacion) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->ocupacion = $ocupacion;
    }

    public function clasificar() {
        // Condiciones para determinar si es un extraterrestre
        $esExtraterrestre = false;

        // Verificar si el nombre o el apellido contienen la letra 'x'
        if (stripos($this->nombre, 'x') !== false || stripos($this->apellido, 'x') !== false) {
            $esExtraterrestre = true;
        }

        // Mostrar el resultado de la clasificación
        if ($esExtraterrestre) {
            echo "¡Alerta! Esta persona es un extraterrestre.\n con ocupacion $this->ocupacion\n";
            return $this->nombre;
        } else {
            echo "Esta persona es humana.\n y se llama $this->nombre\n" ;
            return $this->apellido;
        }
    }
}

// Pedir al usuario su nombre y apellido
echo "Ingrese su nombre: ";
$nombre = trim(fgets(STDIN));

echo "Ingrese su apellido: ";
$apellido = trim(fgets(STDIN));

echo "ingrese su ocupacion: ";
$ocupation = trim(fgets(STDIN));

// Crear una instancia de la clase ClasificadorPersona
$clasificador = new ClasificadorPersona($nombre, $apellido, $ocupation);

// Clasificar a la persona
$clasificador->clasificar();

echo $clasificador->clasificar(); // Salida: Juan



?>
