<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('inicio_sesion');
    session_start();
}

// body gestiona si está logueado
if (!isset($_SESSION['usuario'])) {
    // En caso no esté logueado solo toma main con el contenido de login1.php
    $_SESSION['navegar'] = 'login1';
    include_once __DIR__ . "/layouts/main.php";
} else {
    // En caso esté logueado coloca también la navegación header.php y luego main.php
    include_once __DIR__ . "/layouts/header.php";
    include_once __DIR__ . "/layouts/main.php";
}

// Incluir scripts al final
include_once __DIR__ . "/layouts/scripts.php";

session_write_close();
?>
