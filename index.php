<?php
session_start();

require_once 'config.php';
require_once 'utils/Fechas.php';
require_once 'modelo/conexion.php';
require_once 'modelo/modelo.php';
require_once 'controlador/controlador.php';

try {
    $app = new Controlador();
    $app->iniciar();
} catch (\Exception $e) {
    echo "Error al instanciar controlador: " . $e->getMessage();
}
?>