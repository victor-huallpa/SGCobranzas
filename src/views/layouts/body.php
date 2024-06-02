<?php
session_start();
if(!empty($_SESSION['navegar']) && (
    $_SESSION['navegar'] === 'principal' ||
    $_SESSION['navegar'] === 'registrar' ||
    $_SESSION['navegar'] === 'modificar' ||
    $_SESSION['navegar'] === 'generarR' ||
    $_SESSION['navegar'] === 'proveedores' ||
    $_SESSION['navegar'] === 'entidades' ||
    $_SESSION['navegar'] === 'usuarios'
)){
    include_once "../src/views/view/".$_SESSION['navegar'].".php";
    unset($_SESSION['navegar']);
    // echo "<script>alert('".$_SESSION['navegar']."')</script>";
}else{
    include_once "../src/views/view/principal.php";
    unset($_SESSION['navegar']);
    // echo "<script>alert('algo salio mal')</script>";
}