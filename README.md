# CRM de ventasº - Sistema de Gestión de Usuarios

Sistema básico de gestión de usuarios con roles y permisos, desarrollado en PHP como proyecto educativo.

## Características

- **Autenticación segura**: Login con validación de credenciales y hash de contraseñas
- **Sistema de permisos**: Control de acceso basado en roles (RBAC)
- **Gestión de usuarios**: Crear, editar, ver y eliminar usuarios
- **Grupos y permisos**: Sistema flexible de asignación de permisos
- **Interfaz responsive**: Diseño adaptable a dispositivos móviles
- **Seguridad**: Protección CSRF, validación de datos, sesiones seguras

## Tecnologías Utilizadas

- PHP 7.4+
- MySQL 5.7+
- HTML5
- CSS3
- JavaScript (Vanilla)

## Estructura del Proyecto

```
crm_project/
├── config/              # Configuración de la aplicación
│   ├── config.php       # Configuración general
│   └── database.php     # Conexión a base de datos
├── includes/            # Clases y funciones
│   ├── Usuario.php      # Modelo de Usuario
│   ├── Grupo.php        # Modelo de Grupo
│   ├── Permiso.php      # Modelo de Permiso
│   └── funciones.php    # Funciones auxiliares
├── admin/               # Panel de administración
│   ├── index.php        # Dashboard
│   ├── usuarios.php     # Lista de usuarios
│   ├── crear_usuario.php
│   ├── editar_usuario.php
│   ├── eliminar_usuario.php
│   └── mi_perfil.php
├── public/              # Archivos públicos
│   ├── css/
│   ├── js/
│   ├── index.php
│   ├── login.php
│   └── logout.php
├── views/               # Vistas compartidas
│   └── header.php
├── database.sql         # Script de base de datos
├── .htaccess           # Configuración Apache
└── README.md           # Documentación
```

## Instalación

### Requisitos Previos

- Servidor Apache con PHP 7.4 o superior
- MySQL 5.7 o superior
- Extensión PDO de PHP habilitada

### Pasos de Instalación

1. **Clonar o descargar el proyecto**
   ```bash
   # Colocar en la carpeta htdocs de XAMPP o www de WAMP
   ```

2. **Crear la base de datos**
   - Abrir phpMyAdmin (http://localhost/phpmyadmin)
   - Importar el archivo `database.sql`
   - O ejecutar el script SQL manualmente

3. **Configurar la conexión**
   - Editar `config/database.php`
   - Ajustar las credenciales si es necesario:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'crm_educativo');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Configurar la URL base**
   - Editar `config/config.php`
   - Ajustar `BASE_URL` según tu instalación:
   ```php
   define('BASE_URL', 'http://localhost/Crm/');
   ```

5. **Acceder al sistema**
   - URL: http://localhost/Crm/
   - Usuario: admin@crm.com
   - Contraseña: admin123

## Uso del Sistema

### Roles Predefinidos

1. **Administrador**
   - Crear usuarios
   - Editar usuarios
   - Eliminar usuarios
   - Ver usuarios
   - Gestionar permisos

2. **Usuario**
   - Ver usuarios (solo lectura)

### Permisos Disponibles

- `crear_usuarios`: Permite crear nuevos usuarios
- `editar_usuarios`: Permite editar usuarios existentes
- `eliminar_usuarios`: Permite eliminar usuarios
- `ver_usuarios`: Permite ver la lista de usuarios
- `gestionar_permisos`: Permite gestionar permisos y grupos

### Crear Nuevo Usuario

1. Iniciar sesión como administrador
2. Ir a "Crear Usuario"
3. Completar el formulario
4. Asignar un grupo
5. Guardar

## Seguridad Implementada

- **Hash de contraseñas**: Uso de `password_hash()` con algoritmo bcrypt
- **Protección CSRF**: Tokens de seguridad en formularios
- **Validación de datos**: Sanitización de inputs del usuario
- **Preparación de consultas**: PDO con prepared statements
- **Sesiones seguras**: Configuración de cookies httponly
- **Control de acceso**: Verificación de permisos en cada acción

## Base de Datos

### Tablas

1. **usuarios**
   - id, nombre, email, password, grupo_id, activo, fecha_creacion, fecha_actualizacion

2. **grupos**
   - id, nombre, descripcion, fecha_creacion

3. **permisos**
   - id, nombre, descripcion, fecha_creacion

4. **grupo_permisos**
   - grupo_id, permiso_id

## Personalización

### Agregar Nuevos Permisos

```sql
INSERT INTO permisos (nombre, descripcion) VALUES 
('nombre_permiso', 'Descripción del permiso');

-- Asignar a un grupo
INSERT INTO grupo_permisos (grupo_id, permiso_id) VALUES (1, LAST_INSERT_ID());
```

### Crear Nuevo Grupo

```sql
INSERT INTO grupos (nombre, descripcion) VALUES 
('Nombre del Grupo', 'Descripción');
```

## Mejoras Futuras

- [ ] Recuperación de contraseña
- [ ] Cambio de contraseña
- [ ] Logs de actividad
- [ ] Paginación de tablas
- [ ] Búsqueda y filtros
- [ ] Exportación de datos
- [ ] API REST
- [ ] Módulo de clientes
- [ ] Módulo de ventas

## Soporte

Este es un proyecto educativo. Para preguntas o sugerencias, consulta la documentación de PHP y MySQL.

## Licencia

Proyecto educativo de código abierto. Libre para usar y modificar.

## Autor

Desarrollado como material educativo para aprendizaje de PHP y sistemas CRUD.
