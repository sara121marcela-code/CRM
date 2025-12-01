<?php
$usuario_actual = obtenerUsuarioActual();
?>
<header class="header">
    <div class="header-container">
        <div class="logo">
            <a href="<?php echo ADMIN_URL; ?>index.php">CRM de ventas</a>
        </div>

        <nav class="nav">
            <a href="<?php echo ADMIN_URL; ?>index.php">Inicio</a>

            <?php if (tienePermiso('ver_usuarios')): ?>
                <a href="<?php echo ADMIN_URL; ?>usuarios.php">Usuarios</a>
            <?php endif; ?>

            <div class="user-menu">
                <span>👤 <?php echo htmlspecialchars($usuario_actual['nombre']); ?></span>
                <div class="dropdown">
                    <a href="<?php echo ADMIN_URL; ?>mi_perfil.php">Mi Perfil</a>
                    <a href="<?php echo BASE_URL; ?>public/logout.php">Cerrar Sesión</a>
                </div>
            </div>
        </nav>
    </div>
</header>
