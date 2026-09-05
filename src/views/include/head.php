<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('inicio_sesion');
    session_start();
}

// Manejo de rutas limpias (.htaccess rewrite)
if (isset($_GET['route'])) {
    $route = trim($_GET['route'], '/');
    if ($route === 'login' || $route === 'login1') {
        $_SESSION['navegar'] = 'login1';
    } elseif ($route === 'inicio' || $route === 'principal' || $route === '') {
        $_SESSION['navegar'] = 'principal';
    } else {
        $_SESSION['navegar'] = $route;
    }
}

// Validar el inicio de sesión antes de que cargue la página
if (!isset($_SESSION['usuario'])) {
    $_SESSION['navegar'] = 'login1';
} else {
    // Si ya inició sesión pero quedó en login1 o no hay navegación, establecer por defecto principal
    if (!isset($_SESSION['navegar']) || $_SESSION['navegar'] === 'login1') {
        $_SESSION['navegar'] = 'principal';
    }

    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        if(isset($_GET['navegacion'])){
            $_SESSION['navegar'] = $_GET['navegacion'];
            unset($_GET['navegacion']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Inicio</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="./resources/css/main.css">
</head>
