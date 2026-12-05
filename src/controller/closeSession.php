<?php
session_name('inicio_sesion');
session_start();

class CloseSession {
    public function __construct() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->destroySession();
        }
    }

    public function destroySession() {
        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();

        if (isset($_COOKIE['inicio_sesion'])) {
            setcookie('inicio_sesion', '', time() - 3600, '/');
        }

        header('Location: ../../public/index.php');
        exit();
    }
}

$closeSession = new CloseSession();
