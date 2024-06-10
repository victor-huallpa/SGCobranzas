<?php
session_name('inicio_sesion');
session_start();
class Body{
    //incluir el ocntedino de acurdo a la accion de navegar
    public function navegar($navegar){
        if($navegar === 'principal')
        {
            include_once "../src/views/view/".$navegar.".php";
            include_once "../src/views/view/".$navegar.".php";
                
        }
        elseif($navegar === 'registrar' ||
                $navegar === 'modificar' ||
                $navegar === 'generarR' ||
                $navegar === 'datos_u')//considerar que quien sea lo puede ver pero a la hora de generar tienen que pedir usuario
        {
            if(!empty($navegar) && (($_SESSION['usuarioP'] === "ADMIN" || $_SESSION['usuarioP'] === "MASTER")))
            {   
                include_once "../src/views/view/".$navegar.".php";
            }
            else{
                header('location: ../src/views/view/login1.php');
                exit();
            }
        }
        elseif($navegar === 'proveedores' ||
                $navegar === 'entidades' ||
                $navegar === 'ordenesC' ||
                $navegar === 'usuarios')
        {
            if(!empty($_SESSION['usuarioP']) && $_SESSION['usuarioP'] === "ADMIN")
            {
                include_once "../src/views/view/".$navegar.".php";
            }
            else{
                // include_once "../src/views/view/login1.php";
                header('location: ../src/views/view/login1.php');
                exit();
            }
        }
        else{
            include_once "../src/views/view/principal.php";
            unset($_SESSION['navegar']); /// es caso de que quieran realizar una 
            // echo "<script>alert('algo salio mal')</script>";
            }
    }
}
$objBody = new Body();
if(!empty($_SESSION['navegar']) || isset($_SESSION['navegar'])){
    $navegar = $_SESSION['navegar'];
    // unset($_SESSION['navegar']);
    $objBody->navegar($navegar);
    unset($navegar);
}else{
    include_once "../src/views/view/principal.php";
    unset($_SESSION['navegar']); /// es caso de que quieran realizar una 
    // echo "<script>alert('algo salio mal')</script>";
}
session_write_close();