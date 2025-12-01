<?php
require_once '../config/config.php';
require_once '../includes/Usuario.php';
require_once '../includes/funciones.php';

// Si ya está logueado, redirigir al panel
if (estaLogueado()) {
    header('Location: ../admin/index.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizar($_POST['email']);
    $password = $_POST['password'];
  
    $usuario = new Usuario();
    $usuarioData = $usuario->verificarCredenciales($email, $password);

    if ($usuarioData) {
        $_SESSION['usuario_id'] = $usuarioData['id'];
        $_SESSION['usuario_nombre'] = $usuarioData['nombre'];
        $_SESSION['usuario_email'] = $usuarioData['email'];
        $_SESSION['grupo_id'] = $usuarioData['grupo_id'];

        header('Location: ../admin/index.php');
        exit();
    } else {
        $error = 'Email o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CRM de ventas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1>CRM de ventas</h1>
            <h2>Iniciar Sesión</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
            </form>

            <!-- <div class="login-info">
                <p><strong>Usuario de prueba:</strong></p>
                <p>Email: admin@crm.com</p>
                <p>Contraseña: admin123</p>
            </div> -->
        </div>
    </div>
</body>
</html>
