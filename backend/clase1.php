<?php

class SerVivo {
  public $nombre;
  public $apellido;
  
  public function __construct($nombre, $apellido) {
    $this->nombre = $nombre;
    $this->apellido = $apellido;
  }
  
  public function identificarse() {
    return "Soy un ser vivo"; 
  }
}

class Persona extends SerVivo {
  public function identificarse() {
    return "Soy una persona y me llamo $this->nombre $this->apellido"; 
  }
}

class Animal extends SerVivo {
  public function hacerRuido() {
    return "Hago ruidos de animal";
  }  
}

echo "Ingresa tu nombre: ";
$nombre = readline();

echo "Ingresa tu apellido: ";  
$apellido = readline();

echo "Eres una (1) Persona o (2) Animal: ";
$opcion = readline();

if ($opcion == 1) {
  $sujeto = new Persona($nombre, $apellido);  
} else {
  $sujeto = new Animal($nombre, $apellido);
}

echo $sujeto->identificarse();