<?php
session_start();
if(!empty($_SESSION['navegar']) && 
    ($_SESSION['navegar'] === 'principal')
    ){
        include_once "../src/views/view/".$_SESSION['navegar'].".php";
        unset($_SESSION['navegar']);
        // echo "<script>alert('".$_SESSION['navegar']."')</script>";
}elseif(!empty($_SESSION['navegar']) && (
    $_SESSION['navegar'] === 'registrar' ||
    $_SESSION['navegar'] === 'modificar' ||
    $_SESSION['navegar'] === 'generarR')
    ){
        if(!empty($_SESSION['usuarioM']) && $_SESSION['usuarioM'] === true){
            include_once "../src/views/view/".$_SESSION['navegar'].".php";
        }else{
            // include_once "../src/views/view/login.php";
            // include_once "../src/views/view/login1.php";
            header('location: ../src/views/view/login1.php');
        }
}elseif(!empty($_SESSION['navegar']) && 
    ($_SESSION['navegar'] === 'proveedores' ||
    $_SESSION['navegar'] === 'entidades' ||
    $_SESSION['navegar'] === 'usuarios')
    ){
        if(!empty($_SESSION['usuarioA']) && $_SESSION['usuarioA'] === true){
            include_once "../src/views/view/".$_SESSION['navegar'].".php";
        }else{
            include_once "../src/views/view/login.php";
            // include_once "../src/views/view/login1.php";
            // header('location: ../src/views/view/login1.php');
        }
}else{
    include_once "../src/views/view/principal.php";
    unset($_SESSION['navegar']);
    // echo "<script>alert('algo salio mal')</script>";
}