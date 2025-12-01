<?php
require_once '../config/config.php';
require_once '../includes/Usuario.php';
require_once '../includes/Grupo.php';
require_once '../includes/Permiso.php';
require_once '../includes/funciones.php';

requerirLogin();

$usuario_actual = obtenerUsuarioActual();
$grupo_model = new Grupo();
$permiso_model = new Permiso();

$permisos = [];
if ($usuario_actual['grupo_id']) {
    $permisos = $grupo_model->obtenerPermisos($usuario_actual['grupo_id']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - CRM de ventas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../views/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Mi Perfil</h1>
            <a href="index.php" class="btn btn-secondary">← Volver</a>
        </div>

        <div class="profile-container">
            <div class="profile-card">
                <h2>Información Personal</h2>
                <div class="profile-info">
                    <div class="info-row">
                        <span class="label">Nombre:</span>
                        <span class="value"><?php echo htmlspecialchars($usuario_actual['nombre']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Email:</span>
                        <span class="value"><?php echo htmlspecialchars($usuario_actual['email']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Grupo:</span>
                        <span class="value"><?php echo htmlspecialchars($usuario_actual['grupo_nombre'] ?? 'Sin grupo'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Estado:</span>
                        <span class="value">
                            <span class="badge badge-success">Activo</span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="label">Miembro desde:</span>
                        <span class="value"><?php echo date('d/m/Y', strtotime($usuario_actual['fecha_creacion'])); ?></span>
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <h2>Mis Permisos</h2>
                <div class="permisos-list">
                    <?php if (count($permisos) > 0): ?>
                        <ul>
                            <?php foreach ($permisos as $permiso): ?>
                                <li>
                                    <strong><?php echo htmlspecialchars($permiso['nombre']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($permiso['descripcion']); ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No tienes permisos asignados</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
