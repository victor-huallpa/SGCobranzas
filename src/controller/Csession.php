<?php
session_name('inicio_sesion');
session_start();

//cerrar session

// if($accion === 'salir'){
    session_destroy();
    setcookie('inicio_sesion', '', time() - 1, '/');
    header('location: ../../public/index.php');
    // header('location: ../../../public/index.php');
    
// }

