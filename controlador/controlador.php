<?php 
class Controlador {
    public function __construct()
    {
        // usar para capturar errores
        // throw new \Exception('Not implemented');
    }
    public function iniciar() 
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        // var_dump($_SESSION);

        if (isset($_GET['accion']) && $_GET['accion'] == 'salir' ) 
        {
            $this->cerrar_sesion();
        }

        if (empty($_SESSION['auth'])) {
            $this->login();
            return;
        }

        $mesSeleccionado = Fechas::mesAnterior();

        if (isset($_POST['mes'])) {
            $mes = (int) $_POST['mes'];
            if ($mes >= 1 && $mes <= 12) {
                $mesSeleccionado = $mes;
            }
        }

        $modelo = new Modelo();
        $resultado = null;

        $base = '';
        $clave = '';

        $columnas = array(
            't22', 't22y', 't23', 't23y', 't24', 't24y', 't25', 't25y', 't26', 't26y',
            't27', 't27y', 't28', 't28y', 't29', 't29y', 't30', 't30y', 't31', 't31y',
            't32', 't32y', 't33', 'pares'
        );

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $base = isset($_POST['base'])   ? $_POST['base'] : '';
            $clave = isset($_POST['clave']) ? trim($_POST['clave']) : '';
            
            if ($base !== '' && $clave !== '') {
                $resultado = $modelo->inventarioActual($base, $clave, $mesSeleccionado);
            }
        }

        // if ($base !== '' && $clave !== '') {
        //     var_dump(bin2hex($clave));
        //     exit;
        // }

        require dirname(dirname(__FILE__)) . '/vista/vista.php';
    }

    public function cerrar_sesion() 
    {
        // vaciar datos de la session
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header('Location: index.php');
        exit;
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user     = isset($_POST['user'])     ? $_POST['user'] : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            if ($user !== LOGIN_USER || $password !== LOGIN_PASS) {
                $_SESSION['error'] = "Credenciales no validas";
                header('Location: index.php');
                exit;
            } 
            
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            header('Location: index.php');
            exit;
        }
        $error = isset($_SESSION['error']) ? $_SESSION['error'] : null;
        unset($_SESSION['error']);

        require dirname(dirname(__FILE__)) . '/vista/login.php';
    }
}
 ?>