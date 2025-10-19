document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const dniInput = document.getElementById('user-dni');
    const passwordInput = document.getElementById('user-password');
    const enterBtn = document.getElementById('enterBtn');
    const btnText = document.getElementById('btn-text');

    // Validación de DNI en tiempo real
    dniInput.addEventListener('input', function(e) {
        const dni = e.target.value.replace(/\D/g, '').substring(0, 8);
        e.target.value = dni;
        
        if (dni.length === 8) {
            hideError('dni-error');
        }
    });

    // Validación del formulario
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (validateForm()) {
            submitForm();
        }
    });

    function validateForm() {
        let isValid = true;
        const dni = dniInput.value.trim();
        const password = passwordInput.value.trim();

        // Validar DNI
        if (dni.length !== 8) {
            showError('dni-error', 'El DNI debe tener exactamente 8 dígitos');
            isValid = false;
        }

        // Validar contraseña
        if (password.length < 6) {
            showError('password-error', 'La contraseña debe tener al menos 6 caracteres');
            isValid = false;
        } else if (password.length > 20) {
            showError('password-error', 'La contraseña es demasiado larga');
            isValid = false;
        }

        return isValid;
    }

    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        errorElement.style.display = 'block';
        
        // Agregar clase de error al input
        const inputElement = document.getElementById(elementId.replace('-error', ''));
        inputElement.style.borderColor = '#e74c3c';
    }

    function hideError(elementId) {
        const errorElement = document.getElementById(elementId);
        errorElement.style.display = 'none';
        
        // Remover clase de error del input
        const inputElement = document.getElementById(elementId.replace('-error', ''));
        inputElement.style.borderColor = '#e1e5e9';
    }

    function showMessage(message, type) {
        const messageContainer = document.getElementById('message-container');
        messageContainer.textContent = message;
        messageContainer.className = type === 'error' ? 'error-message' : 'success-message';
        messageContainer.style.display = 'block';
    }

    function hideMessage() {
        const messageContainer = document.getElementById('message-container');
        messageContainer.style.display = 'none';
    }

    function submitForm() {
        // Mostrar estado de carga
        enterBtn.classList.add('btn-loading');
        btnText.textContent = 'VERIFICANDO...';
        enterBtn.disabled = true;

        // Ocultar mensajes anteriores
        hideMessage();

        // Enviar formulario después de una breve pausa para UX
        setTimeout(() => {
            loginForm.submit();
        }, 500);
    }

    // Limpiar errores al empezar a escribir
    dniInput.addEventListener('input', () => hideError('dni-error'));
    passwordInput.addEventListener('input', () => hideError('password-error'));
});