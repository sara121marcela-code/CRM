<?php

// Configuración de sesión segura
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Cambiar a 1 si usas HTTPS

// Tiempo de expiración de sesión (30 minutos)
define('SESSION_TIMEOUT', 1800);

// Configuración general del sistema
session_start();

// Configuración de zona horaria
date_default_timezone_set('America/Bogota');

// Configuración de errores (cambiar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// URLs del sistema
define('BASE_URL', 'http://localhost/Crm/');
define('ADMIN_URL', BASE_URL . 'admin/');


// Verificar timeout de sesión
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . 'public/login.php');
    exit();
}
$_SESSION['last_activity'] = time();

// Incluir la conexión a la base de datos
require_once __DIR__ . '/database.php';
?>
