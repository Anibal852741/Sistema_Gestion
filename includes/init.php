<?php
// Iniciar la sesión para poder usar variables de sesión (ej. para mensajes flash).
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Asegurar zona horaria Perú para toda la aplicación PHP
date_default_timezone_set('America/Lima');

// Definir la ruta raíz del proyecto.
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__) . '/');
}

// Cargar la configuración de la base de datos.
require_once 'config.php';

// Cargar el autoloader de Composer.
require_once ROOT_PATH . 'vendor/autoload.php';

// Cargar la clase de la base de datos.
require_once ROOT_PATH . 'includes/database.php';

/**
 * Función de ayuda para establecer mensajes flash.
 * @param string $type 'success', 'danger', 'warning', 'info'
 * @param string $message El mensaje a mostrar.
 */
function setMessage($type, $message) {
    $_SESSION['message'] = ['type' => $type, 'text' => $message];
}
?>