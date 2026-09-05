<?php
session_name('inicio_sesion');
session_start();
require_once "../model/Musuarios.php";

class UsuariosC {
    private $model;

    public function __construct() {
        $this->model = new UsuariosM();
    }

    public function gestionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = isset($_POST['accion']) ? $_POST['accion'] : 'registrar';

            if ($accion === 'deshabilitar') {
                $idPersona = isset($_POST['idPersona']) ? intval($_POST['idPersona']) : 0;
                if ($idPersona > 0) {
                    $resultado = $this->model->deshabilitarUsuario($idPersona);
                    if ($resultado) {
                        $_SESSION['mensaje'] = "<script>alert('Usuario deshabilitado exitosamente.');</script>";
                    } else {
                        $_SESSION['mensaje'] = "<script>alert('Error al deshabilitar el usuario.');</script>";
                    }
                }
                header("location: ./../../public/index.php");
                exit();
            }

            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
            $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';
            $celular = isset($_POST['celular']) ? trim($_POST['celular']) : '';
            $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
            $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
            $contrasenia = isset($_POST['contrasenia']) ? trim($_POST['contrasenia']) : '';
            $privilegio = isset($_POST['privilegio']) ? trim($_POST['privilegio']) : '';
            $fechaCreacion = date('Y-m-d');

            if (empty($nombre) || empty($apellido) || empty($dni) || empty($usuario) || empty($privilegio)) {
                $_SESSION['mensaje'] = "<script>alert('Por favor complete todos los campos obligatorios.');</script>";
                header("location: ./../../public/index.php");
                exit();
            }

            $datosPersona = [
                'nombre' => $nombre,
                'apellido' => $apellido,
                'dni' => $dni,
                'celular' => $celular,
                'correo' => $correo
            ];

            $datosUsuario = [
                'usuario' => $usuario,
                'contrasenia' => $contrasenia,
                'privilegio' => $privilegio,
                'fechaCreacion' => $fechaCreacion
            ];

            if ($accion === 'actualizar') {
                $idPersona = isset($_POST['idPersona']) ? intval($_POST['idPersona']) : 0;
                $resultado = $this->model->actualizarUsuario($idPersona, $datosPersona, $datosUsuario);
                if ($resultado) {
                    $_SESSION['mensaje'] = "<script>alert('Usuario actualizado exitosamente.');</script>";
                } else {
                    $_SESSION['mensaje'] = "<script>alert('Error al actualizar el usuario.');</script>";
                }
            } else {
                if (empty($contrasenia)) {
                    $_SESSION['mensaje'] = "<script>alert('La contraseña es obligatoria para nuevos usuarios.');</script>";
                    header("location: ./../../public/index.php");
                    exit();
                }
                $resultado = $this->model->insertarUsuario($datosPersona, $datosUsuario);
                if ($resultado) {
                    $_SESSION['mensaje'] = "<script>alert('Usuario registrado exitosamente.');</script>";
                } else {
                    $_SESSION['mensaje'] = "<script>alert('Error al registrar el usuario.');</script>";
                }
            }

            header("location: ./../../public/index.php");
            exit();
        }
    }
}

$controller = new UsuariosC();
$controller->gestionar();
session_write_close();
