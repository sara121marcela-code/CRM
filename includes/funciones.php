<?php
// Función para verificar si el usuario está logueado
function estaLogueado() {
    return isset($_SESSION['usuario_id']);
}

// Función para requerir login
function requerirLogin() {
    if (!estaLogueado()) {
        header('Location: ' . BASE_URL . 'public/login.php');
        exit();
    }
}

// Función para obtener el usuario actual
function obtenerUsuarioActual() {
    if (estaLogueado()) {
        $usuario = new Usuario();
        return $usuario->obtenerPorId($_SESSION['usuario_id']);
    }
    return null;
}

// Función para verificar permisos
function tienePermiso($nombre_permiso) {
    if (!estaLogueado()) {
        return false;
    }

    $permiso = new Permiso();
    return $permiso->usuarioTienePermiso($_SESSION['usuario_id'], $nombre_permiso);
}

// Función para sanitizar input
function sanitizar($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Función para generar token CSRF
function generarTokenCSRF() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Función para verificar token CSRF
function verificarTokenCSRF($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

// Función para mostrar mensajes flash
function setMensaje($tipo, $mensaje) {
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $mensaje];
}

function obtenerMensaje() {
    if (isset($_SESSION['mensaje'])) {
        $mensaje = $_SESSION['mensaje'];
        unset($_SESSION['mensaje']);
        return $mensaje;
    }
    return null;
}
?>
