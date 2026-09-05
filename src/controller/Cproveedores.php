<?php
session_name('inicio_sesion');
session_start();
require_once "../model/Mproveedores.php";

class ProveedoresC {
    private $model;

    public function __construct() {
        $this->model = new ProveedoresM();
    }

    public function gestionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = isset($_POST['accion']) ? $_POST['accion'] : 'registrar';
            $empresa = isset($_POST['empresa']) ? trim($_POST['empresa']) : '';
            $ruc = isset($_POST['ruc']) ? trim($_POST['ruc']) : '';
            $direccion = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';

            if (empty($empresa) || empty($ruc)) {
                $_SESSION['mensaje'] = "<script>alert('Por favor complete los campos obligatorios (Empresa y RUC).');</script>";
                header("location: ./../../public/index.php");
                exit();
            }

            $datos = [
                'empresa' => $empresa,
                'ruc' => $ruc,
                'direccion' => $direccion
            ];

            if ($accion === 'actualizar') {
                $idProveedor = isset($_POST['idProveedor']) ? intval($_POST['idProveedor']) : 0;
                $resultado = $this->model->actualizarProveedor($idProveedor, $datos);
                if ($resultado) {
                    $_SESSION['mensaje'] = "<script>alert('Proveedor actualizado exitosamente.');</script>";
                } else {
                    $_SESSION['mensaje'] = "<script>alert('Error al actualizar el proveedor.');</script>";
                }
            } else {
                $resultado = $this->model->insertarProveedor($datos);
                if ($resultado) {
                    $_SESSION['mensaje'] = "<script>alert('Proveedor registrado exitosamente.');</script>";
                } else {
                    $_SESSION['mensaje'] = "<script>alert('Error al registrar el proveedor.');</script>";
                }
            }

            header("location: ./../../public/index.php");
            exit();
        }
    }
}

$controller = new ProveedoresC();
$controller->gestionar();
session_write_close();
