<?php
require_once '../config/config.php';
require_once '../includes/Usuario.php';
require_once '../includes/Grupo.php';
require_once '../includes/Permiso.php';
require_once '../includes/funciones.php';

requerirLogin();

if (!tienePermiso('editar_usuarios')) {
    header('Location: index.php');
    exit();
}

$usuario_model = new Usuario();
$grupo_model = new Grupo();
$grupos = $grupo_model->obtenerTodos();

// Obtener ID del usuario a editar
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$usuario = $usuario_model->obtenerPorId($id);

if (!$usuario) {
    setMensaje('error', 'Usuario no encontrado');
    header('Location: usuarios.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verificarTokenCSRF($_POST['csrf_token'])) {
        $error = 'Token de seguridad inválido';
    } else {
        $nombre = sanitizar($_POST['nombre']);
        $email = sanitizar($_POST['email']);
        $grupo_id = intval($_POST['grupo_id']);
        $activo = isset($_POST['activo']) ? 1 : 0;

        if (empty($nombre) || empty($email)) {
            $error = 'El nombre y email son obligatorios';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'El email no es válido';
        } else {
            // Verificar si el email ya existe en otro usuario
            $usuario_existente = $usuario_model->obtenerPorEmail($email);
            if ($usuario_existente && $usuario_existente['id'] != $id) {
                $error = 'El email ya está registrado';
            } else {
                if ($usuario_model->actualizar($id, $nombre, $email, $grupo_id, $activo)) {
                    setMensaje('success', 'Usuario actualizado exitosamente');
                    header('Location: usuarios.php');
                    exit();
                } else {
                    $error = 'Error al actualizar el usuario';
                }
            }
        }
    }
} else {
    // Cargar datos para el formulario
    $_POST['nombre'] = $usuario['nombre'];
    $_POST['email'] = $usuario['email'];
    $_POST['grupo_id'] = $usuario['grupo_id'];
    $_POST['activo'] = $usuario['activo'];
}

$csrf_token = generarTokenCSRF();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - CRM de ventas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../views/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Editar Usuario</h1>
            <a href="usuarios.php" class="btn btn-secondary">← Volver</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="" class="form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                <div class="form-group">
                    <label for="nombre">Nombre completo: *</label>
                    <input type="text" id="nombre" name="nombre" required 
                           value="<?php echo htmlspecialchars($_POST['nombre']); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email: *</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($_POST['email']); ?>">
                </div>

                <div class="form-group">
                    <label for="grupo_id">Grupo: *</label>
                    <select id="grupo_id" name="grupo_id" required>
                        <?php foreach ($grupos as $grupo): ?>
                            <option value="<?php echo $grupo['id']; ?>"
                                    <?php echo ($_POST['grupo_id'] == $grupo['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($grupo['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="activo" <?php echo $_POST['activo'] ? 'checked' : ''; ?>>
                        Usuario activo
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
