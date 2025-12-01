<?php
require_once '../config/config.php';
require_once '../includes/Usuario.php';
require_once '../includes/Permiso.php';
require_once '../includes/funciones.php';

requerirLogin();

if (!tienePermiso('eliminar_usuarios')) {
    setMensaje('error', 'No tienes permisos para eliminar usuarios');
    header('Location: usuarios.php');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// No permitir que un usuario se elimine a sí mismo
if ($id == $_SESSION['usuario_id']) {
    setMensaje('error', 'No puedes eliminar tu propio usuario');
    header('Location: usuarios.php');
    exit();
}

$usuario_model = new Usuario();
$usuario = $usuario_model->obtenerPorId($id);

if (!$usuario) {
    setMensaje('error', 'Usuario no encontrado');
    header('Location: usuarios.php');
    exit();
}

if ($usuario_model->eliminar($id)) {
    setMensaje('success', 'Usuario eliminado exitosamente');
} else {
    setMensaje('error', 'Error al eliminar el usuario');
}

header('Location: usuarios.php');
exit();
?>
