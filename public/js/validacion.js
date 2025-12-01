// Validación de formularios
document.addEventListener('DOMContentLoaded', function() {
    // Validación de confirmación de contraseña
    const passwordForm = document.querySelector('form');

    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password');
            const passwordConfirm = document.getElementById('password_confirm');

            if (password && passwordConfirm) {
                if (password.value !== passwordConfirm.value) {
                    e.preventDefault();
                    alert('Las contraseñas no coinciden');
                    passwordConfirm.focus();
                    return false;
                }

                if (password.value.length < 6) {
                    e.preventDefault();
                    alert('La contraseña debe tener al menos 6 caracteres');
                    password.focus();
                    return false;
                }
            }
        });
    }

    // Validación de email
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailRegex.test(this.value)) {
                this.style.borderColor = 'var(--danger-color)';

                // Crear mensaje de error si no existe
                if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('error-message')) {
                    const errorMsg = document.createElement('small');
                    errorMsg.classList.add('error-message');
                    errorMsg.style.color = 'var(--danger-color)';
                    errorMsg.textContent = 'Por favor, ingresa un email válido';
                    this.parentNode.insertBefore(errorMsg, this.nextSibling);
                }
            } else {
                this.style.borderColor = '';
                // Remover mensaje de error si existe
                if (this.nextElementSibling && this.nextElementSibling.classList.contains('error-message')) {
                    this.nextElementSibling.remove();
                }
            }
        });
    });

    // Confirmación antes de eliminar
    const deleteLinks = document.querySelectorAll('a[href*="eliminar"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('¿Estás seguro de que deseas eliminar este elemento?')) {
                e.preventDefault();
                return false;
            }
        });
    });

    // Auto-hide mensajes después de 5 segundos
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});

// Función para mostrar/ocultar contraseña
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

// Validación en tiempo real de campos requeridos
document.querySelectorAll('input[required], select[required]').forEach(field => {
    field.addEventListener('invalid', function() {
        this.classList.add('invalid');
    });

    field.addEventListener('input', function() {
        if (this.validity.valid) {
            this.classList.remove('invalid');
        }
    });
});
