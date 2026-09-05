<?php
include_once "../model/Mmodificar.php"; 
session_name('inicio_sesion');
session_start();

$idOC = isset($_GET['idOC']) ? intval($_GET['idOC']) : 0;
if ($idOC > 0) {
    $obj_registro_m = new ModificarM();
    $pdf = $obj_registro_m->pdf_oc($idOC);

    if ($pdf) {
        $entidad = htmlspecialchars($pdf['Entidad']); // Corregido para obtener la entidad correctamente
        $pdfContent = $pdf['PDF'];

        // Mostrar el PDF en el navegador
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $entidad . '.pdf"');
        echo $pdfContent;
    } else {
        $_SESSION ['mensaje'] = "<script>alert('PDF no encontrado.');</script>";
        header('location: ../../public/index.php');
    }
} else {
    $_SESSION ['mensaje'] = "<script>alert('numero de orden no valido.');</script>";
    header('location: ../../public/index.php');
}
session_write_close();
