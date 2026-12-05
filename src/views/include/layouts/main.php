<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('inicio_sesion');
    session_start();
}

$navegar = isset($_SESSION['navegar']) ? $_SESSION['navegar'] : 'principal';

if (!isset($_SESSION['usuario'])) {
    include_once __DIR__ . "/../../view/login1.php";
} else {
    if ($navegar === 'principal') {
        include_once __DIR__ . "/../../view/principal.php";
    }
    elseif ($navegar === 'registrar' ||
            $navegar === 'registrar_u' ||
            $navegar === 'modificar' ||
            $navegar === 'generarR' ||
            $navegar === 'datos_u')
    {
        if (isset($_SESSION['usuarioP']) && ($_SESSION['usuarioP'] === "ADMIN" || $_SESSION['usuarioP'] === "MASTER")) {
            include_once __DIR__ . "/../../view/" . $navegar . ".php";
        } else {
            include_once __DIR__ . "/../../view/principal.php";
        }
    }
    elseif ($navegar === 'login1' || $navegar === 'login')
    {
        include_once __DIR__ . "/../../view/login1.php";
    }
    elseif ($navegar === 'proveedores' ||
            $navegar === 'entidades' ||
            $navegar === 'ordenesC' ||
            $navegar === 'usuarios')
    {
        if (isset($_SESSION['usuarioP']) && $_SESSION['usuarioP'] === "ADMIN") {
            include_once __DIR__ . "/../../view/" . $navegar . ".php";
        } else {
            include_once __DIR__ . "/../../view/principal.php";
        }
    }
    else {
        include_once __DIR__ . "/../../view/principal.php";
        unset($_SESSION['navegar']);
    }
}
session_write_close();
?>
