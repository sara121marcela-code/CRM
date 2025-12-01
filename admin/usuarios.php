<?php
require_once '../config/config.php';
require_once '../includes/Usuario.php';
require_once '../includes/Grupo.php';
require_once '../includes/Permiso.php';
require_once '../includes/funciones.php';

requerirLogin();

if (!tienePermiso('ver_usuarios')) {
    header('Location: index.php');
    exit();
}

$usuario_model = new Usuario();
$usuarios = $usuario_model->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - CRM de ventas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../views/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Gestión de Usuarios</h1>
            <?php if (tienePermiso('crear_usuarios')): ?>
                <a href="crear_usuario.php" class="btn btn-primary">➕ Crear Usuario</a>
            <?php endif; ?>
        </div>

        <?php
        $mensaje = obtenerMensaje();
        if ($mensaje):
        ?>
            <div class="alert alert-<?php echo $mensaje['tipo']; ?>">
                <?php echo $mensaje['texto']; ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Grupo</th>
                        <th>Estado</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo $usuario['id']; ?></td>
                        <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['grupo_nombre'] ?? 'Sin grupo'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $usuario['activo'] ? 'success' : 'danger'; ?>">
                                <?php echo $usuario['activo'] ? 'Activo' : 'Inactivo'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($usuario['fecha_creacion'])); ?></td>
                        <td>
                            <?php if (tienePermiso('editar_usuarios')): ?>
                                <a href="editar_usuario.php?id=<?php echo $usuario['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                            <?php endif; ?>
                            <?php if (tienePermiso('eliminar_usuarios') && $usuario['id'] != $_SESSION['usuario_id']): ?>
                                <a href="eliminar_usuario.php?id=<?php echo $usuario['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
