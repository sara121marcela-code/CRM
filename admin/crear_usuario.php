<?php
require_once '../config/config.php';
require_once '../includes/Usuario.php';
require_once '../includes/Grupo.php';
require_once '../includes/Permiso.php';
require_once '../includes/funciones.php';

requerirLogin();

if (!tienePermiso('crear_usuarios')) {
    header('Location: index.php');
    exit();
}

$grupo_model = new Grupo();
$grupos = $grupo_model->obtenerTodos();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verificarTokenCSRF($_POST['csrf_token'])) {
        $error = 'Token de seguridad inválido';
    } else {
        $nombre = sanitizar($_POST['nombre']);
        $email = sanitizar($_POST['email']);
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];
        $grupo_id = intval($_POST['grupo_id']);

        // Validaciones
        if (empty($nombre) || empty($email) || empty($password)) {
            $error = 'Todos los campos son obligatorios';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'El email no es válido';
        } elseif (strlen($password) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres';
        } elseif ($password !== $password_confirm) {
            $error = 'Las contraseñas no coinciden';
        } else {
            $usuario_model = new Usuario();

            // Verificar si el email ya existe
            if ($usuario_model->obtenerPorEmail($email)) {
                $error = 'El email ya está registrado';
            } else {
                if ($usuario_model->crear($nombre, $email, $password, $grupo_id)) {
                    setMensaje('success', 'Usuario creado exitosamente');
                    header('Location: usuarios.php');
                    exit();
                } else {
                    $error = 'Error al crear el usuario';
                }
            }
        }
    }
}

$csrf_token = generarTokenCSRF();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - CRM de ventas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../views/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Crear Nuevo Usuario</h1>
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
                           value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email: *</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña: *</label>
                    <input type="password" id="password" name="password" required minlength="6">
                    <small>Mínimo 6 caracteres</small>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirmar contraseña: *</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>

                <div class="form-group">
                    <label for="grupo_id">Grupo: *</label>
                    <select id="grupo_id" name="grupo_id" required>
                        <option value="">Seleccionar grupo</option>
                        <?php foreach ($grupos as $grupo): ?>
                            <option value="<?php echo $grupo['id']; ?>"
                                    <?php echo (isset($_POST['grupo_id']) && $_POST['grupo_id'] == $grupo['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($grupo['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <script src="../public/js/validacion.js"></script>
</body>
</html>
