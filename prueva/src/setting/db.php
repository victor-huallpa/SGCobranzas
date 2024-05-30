<?php

define('DB_HOST', 'localhost'); // Reemplaza con la dirección de tu servidor de base de datos
define('DB_USER', 'vi'); // Reemplaza con tu usuario de base de datos
define('DB_PASSWORD', 'vech'); // Reemplaza con tu contraseña de base de datos
define('DB_NAME', 'prueba'); // Reemplaza con el nombre de tu base de datos

function obtenerConexionBD() {
  try {
    $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
  } catch (PDOException $e) {
    echo 'Error al conectar a la base de datos: ' . $e->getMessage();
    exit;
  }
}
