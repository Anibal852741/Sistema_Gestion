<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include config.php to get BASE_URL
require_once __DIR__ . '/config.php';

// Allow access to AuthController for login/logout even if not logged in
// $controllerName is expected to be defined in the scope where auth_check.php is included (e.g., index.php)
if (!isset($_SESSION['user_id']) && (!isset($controllerName) || $controllerName !== 'AuthController')) {
    // Redirect to login page if not logged in and not trying to access AuthController
    header('Location: ' . BASE_URL . 'views/auth/login.php');
    exit();
}
?>