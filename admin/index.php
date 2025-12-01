<?php
require_once '../config/config.php';
require_once '../includes/Usuario.php';
require_once '../includes/Grupo.php';
require_once '../includes/Permiso.php';
require_once '../includes/funciones.php';

requerirLogin();

$usuario_actual = obtenerUsuarioActual();
$usuario_model = new Usuario();
$usuarios = $usuario_model->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - CRM de ventas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../views/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Panel de Administración</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($usuario_actual['nombre']); ?></p>
        </div>

        <?php
        $mensaje = obtenerMensaje();
        if ($mensaje):
        ?>
            <div class="alert alert-<?php echo $mensaje['tipo']; ?>">
                <?php echo $mensaje['texto']; ?>
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Usuarios</h3>
                <p class="stat-number"><?php echo count($usuarios); ?></p>
            </div>
            <div class="stat-card">
                <h3>Tu Grupo</h3>
                <p class="stat-number"><?php echo htmlspecialchars($usuario_actual['grupo_nombre'] ?? 'Sin grupo'); ?></p>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Acciones Rápidas</h2>
            </div>
            <div class="actions-grid">
                <?php if (tienePermiso('ver_usuarios')): ?>
                    <a href="usuarios.php" class="action-card">
                        <h3>📋 Ver Usuarios</h3>
                        <p>Gestionar usuarios del sistema</p>
                    </a>
                <?php endif; ?>

                <?php if (tienePermiso('crear_usuarios')): ?>
                    <a href="crear_usuario.php" class="action-card">
                        <h3>➕ Crear Usuario</h3>
                        <p>Registrar nuevo usuario</p>
                    </a>
                <?php endif; ?>

                <a href="mi_perfil.php" class="action-card">
                    <h3>👤 Mi Perfil</h3>
                    <p>Ver información personal</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
