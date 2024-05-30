<?php
    $sername = "localhost";
    $username = "vi";
    $password = "vech";
    $db = "vech";
    
    try {
        //crear conexion
        $conn = new PDO("mysql:host=$sername;dbname=$db", $username, $password);
        //establecer el modo error para lanzar exepcion en lugar de mostrar warning
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "conexion exitosa";

        //operaciones/consultas a la base de datos

        //cerrar conexion
        $conn = null;

    }
    catch (PDOException $e){
        die("conexion fallida: " . $e->getMessage());

    }
?>
