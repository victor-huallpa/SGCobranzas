<?php
session_name('inicio_sesion');
session_start();
require_once "../model/Mentidades.php";

class EntidadesC {
    private $model;

    public function __construct() {
        $this->model = new EntidadesM();
    }

    public function gestionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = isset($_POST['accion']) ? $_POST['accion'] : '';

            if ($accion === 'actualizar') {
                $idEntidad = isset($_POST['idEntidad']) ? intval($_POST['idEntidad']) : 0;
                $idJefeAlmacen = isset($_POST['idJefeAlmacen']) ? intval($_POST['idJefeAlmacen']) : 0;
                $entidad = isset($_POST['nombreE']) ? trim($_POST['nombreE']) : '';
                $unidadEje = isset($_POST['unidadEje']) ? trim($_POST['unidadEje']) : '';
                $rucE = isset($_POST['rucE']) ? trim($_POST['rucE']) : '';
                $direccion = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';
                
                $nombreJA = isset($_POST['nombreJA']) ? trim($_POST['nombreJA']) : '';
                $apellidoJA = isset($_POST['apellidoJA']) ? trim($_POST['apellidoJA']) : '';
                $celularJA = isset($_POST['celular']) ? trim($_POST['celular']) : '';

                if (empty($entidad) || empty($unidadEje) || empty($rucE)) {
                    $_SESSION['mensaje'] = "<script>alert('Por favor complete los campos obligatorios de la entidad.');</script>";
                    header("location: ./../../public/index.php");
                    exit();
                }

                $datosEntidad = [
                    'entidad' => strtoupper($entidad),
                    'unidadEje' => $unidadEje,
                    'ruc' => $rucE,
                    'direccion' => strtoupper($direccion)
                ];

                $datosJA = [
                    'nombres' => strtoupper($nombreJA),
                    'apellidos' => strtoupper($apellidoJA),
                    'celular' => $celularJA
                ];

                $resultado = $this->model->actualizarEntidadConJA($idEntidad, $idJefeAlmacen, $datosEntidad, $datosJA);
                if ($resultado) {
                    $_SESSION['mensaje'] = "<script>alert('Entidad y Jefe de Almacén actualizados exitosamente.');</script>";
                } else {
                    $_SESSION['mensaje'] = "<script>alert('Error al actualizar la entidad.');</script>";
                }

                header("location: ./../../public/index.php");
                exit();
            }
        }
    }
}

$controller = new EntidadesC();
$controller->gestionar();
session_write_close();
