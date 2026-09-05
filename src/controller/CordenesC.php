<?php
session_name('inicio_sesion');
session_start();
require_once "../model/Mmodificar.php";

class OrdenesC_Controller {
    private $model;

    public function __construct() {
        $this->model = new ModificarM();
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idOC = isset($_POST['idOC']) ? intval($_POST['idOC']) : 0;
            $numeroOC = isset($_POST['numeroOC']) ? trim($_POST['numeroOC']) : '';
            $idEntidad = isset($_POST['idEntidad']) ? intval($_POST['idEntidad']) : 0;
            $idProveedor = isset($_POST['idProveedor']) ? intval($_POST['idProveedor']) : 0;
            $registroSIAF = isset($_POST['registroSIAF']) ? trim($_POST['registroSIAF']) : '';
            $montoA = isset($_POST['montoA']) ? trim($_POST['montoA']) : '';
            $numeroG = isset($_POST['numeroG']) ? trim($_POST['numeroG']) : '';
            $numeroF = isset($_POST['numeroF']) ? trim($_POST['numeroF']) : '';
            $fase = isset($_POST['fase']) ? trim($_POST['fase']) : '';
            $estado = isset($_POST['estado']) ? trim($_POST['estado']) : '';
            $fechaInterna = isset($_POST['fechaInterna']) ? trim($_POST['fechaInterna']) : '';
            $fechaVencimiento = isset($_POST['fechaVencimiento']) ? trim($_POST['fechaVencimiento']) : '';
            $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';

            if ($idOC <= 0 || empty($numeroOC) || empty($idEntidad) || empty($idProveedor) || empty($montoA) || empty($fase) || empty($estado)) {
                $_SESSION['mensaje'] = "<script>alert('Por favor complete todos los campos obligatorios.');</script>";
                header("location: ./../../public/index.php");
                exit();
            }

            $pdfContent = null;
            if (isset($_FILES['OCpdf']) && $_FILES['OCpdf']['error'] === UPLOAD_ERR_OK) {
                if ($_FILES['OCpdf']['type'] === 'application/pdf') {
                    $pdfContent = file_get_contents($_FILES['OCpdf']['tmp_name']);
                }
            }

            $datos = [
                'numeroOC' => $numeroOC,
                'idEntidad' => $idEntidad,
                'idProveedor' => $idProveedor,
                'registroSIAF' => $registroSIAF,
                'montoAdeudo' => $montoA,
                'guiaRemision' => $numeroG,
                'factura' => $numeroF,
                'fase' => $fase,
                'estado' => $estado,
                'fechaInterna' => $fechaInterna,
                'fechaVencimiento' => $fechaVencimiento,
                'descripcion' => $descripcion
            ];

            $resultado = $this->model->updateFullOrder($idOC, $datos, $pdfContent);
            if ($resultado) {
                $_SESSION['mensaje'] = "<script>alert('Orden de Compra actualizada exitosamente.');</script>";
            } else {
                $_SESSION['mensaje'] = "<script>alert('Error al actualizar la Orden de Compra.');</script>";
            }

            header("location: ./../../public/index.php");
            exit();
        }
    }
}

$controller = new OrdenesC_Controller();
$controller->actualizar();
session_write_close();
