<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --primary-light: #dbeafe;
            --secondary: #0f766e;
            --accent: #dc2626;
            --light: #f8fafc;
            --dark: #1e293b;
            --gray: #64748b;
            --gray-light: #f1f5f9;
            --gray-border: #e2e8f0;
            --success: #059669;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .reset-container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 12px;
            box-shadow: 
                0 4px 6px -1px rgba(0, 0, 0, 0.05),
                0 10px 15px -3px rgba(0, 0, 0, 0.08),
                0 0 0 1px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            padding: 48px 40px;
            position: relative;
        }

        .reset-header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .logo-container {
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--gray-border);
        }

        .logo-container img {
            max-width: 300px;
            max-height: 140px;
            display: block;
            margin: 0 auto;
        }

        .brand-title {
            color: var(--dark);
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.025em;
            margin-bottom: 8px;
        }

        .form-title {
            color: var(--gray);
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.025em;
        }

        .reset-form {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
        }

        .form-group label {
            color: var(--dark);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .input-container {
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid var(--gray-border);
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
            background-color: white;
            color: var(--dark);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }

        .form-group input::placeholder {
            color: #94a3b8;
        }

        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 16px;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray);
            transition: all 0.2s ease;
            font-size: 16px;
            background: none;
            border: none;
            padding: 4px;
            border-radius: 4px;
        }

        .toggle-password:hover {
            color: var(--primary);
            background-color: var(--primary-light);
        }

        .error-message {
            color: var(--accent);
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .error-message i {
            font-size: 14px;
        }

        .valid-feedback {
            color: var(--success);
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .valid-feedback i {
            font-size: 14px;
        }

        .form-footer {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 8px;
        }

        .login-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .login-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .submit-button {
            width: 100%;
            padding: 14px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            letter-spacing: 0.025em;
        }

        .submit-button:hover:not(:disabled) {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
        }

        .submit-button:active {
            transform: translateY(0);
        }

        .submit-button:disabled {
            background-color: var(--gray);
            cursor: not-allowed;
            opacity: 0.6;
        }

        .password-requirements {
            margin-top: 8px;
            padding: 12px;
            background-color: var(--gray-light);
            border-radius: 6px;
            font-size: 13px;
        }

        .password-requirements small {
            display: block;
            margin-bottom: 8px;
            color: var(--gray);
            font-weight: 600;
        }

        .password-requirements ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .password-requirements li {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
            font-size: 12px;
            color: var(--gray);
        }

        .password-requirements li.valid {
            color: var(--success);
        }

        .password-requirements li i {
            font-size: 12px;
            width: 14px;
        }

        .status-message {
            padding: 14px 16px;
            margin-bottom: 24px;
            border-radius: 8px;
            background-color: rgba(30, 64, 175, 0.05);
            color: var(--primary);
            text-align: center;
            font-size: 14px;
            border: 1px solid rgba(30, 64, 175, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .status-message.error {
            background-color: rgba(220, 38, 38, 0.05);
            color: var(--accent);
            border-color: rgba(220, 38, 38, 0.1);
        }

        .status-message.success {
            background-color: rgba(5, 150, 105, 0.05);
            color: var(--success);
            border-color: rgba(5, 150, 105, 0.1);
        }

        .security-notice {
            text-align: center;
            margin-top: 20px;
            padding: 12px;
            background-color: var(--gray-light);
            border-radius: 6px;
            font-size: 12px;
            color: var(--gray);
        }

        .security-notice i {
            color: var(--primary);
            margin-right: 6px;
        }

        .is-invalid {
            border-color: var(--accent) !important;
        }

        .is-valid {
            border-color: var(--success) !important;
        }

        @media (max-width: 480px) {
            .reset-container {
                padding: 32px 24px;
                border-radius: 8px;
            }
            
            .brand-title {
                font-size: 22px;
            }
            
            .form-title {
                font-size: 14px;
            }

            .logo-container img {
                max-width: 240px;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reset-container {
            animation: fadeIn 0.4s ease-out;
        }

        .submit-button.loading {
            pointer-events: none;
            position: relative;
            color: transparent;
        }

        .submit-button.loading::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            top: 50%;
            left: 50%;
            margin-top: -9px;
            margin-left: -9px;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: button-loading-spinner 0.8s linear infinite;
        }

        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }
            to {
                transform: rotate(1turn);
            }
        }

        .submit-button:focus,
        .login-link:focus,
        .toggle-password:focus {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        @if(session('status'))
            <div class="status-message success">
                <i class="fas fa-check-circle"></i>
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="status-message error">
                <i class="fas fa-exclamation-circle"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <div class="reset-header">
            <h1 class="brand-title">RESTABLECER CONTRASEÑA</h1>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="reset-form" id="resetForm">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <div class="input-container">
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email', $request->email) }}" 
                        required 
                        autofocus 
                        autocomplete="email"
                        placeholder="usuario@ejemplo.com"
                    >
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Nueva Contraseña</label>
                <div class="password-container">
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder="Cree una contraseña segura"
                    >
                    <button type="button" class="toggle-password" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                
                <div class="password-requirements">
                    <small>La contraseña debe contener:</small>
                    <ul>
                        <li id="req-length"><i class="fas fa-times-circle"></i> Mínimo 6 caracteres</li>
                        <li id="req-uppercase"><i class="fas fa-times-circle"></i> 1 letra mayúscula</li>
                        <li id="req-lowercase"><i class="fas fa-times-circle"></i> 1 letra minúscula</li>
                        <li id="req-number"><i class="fas fa-times-circle"></i> 1 número</li>
                        <li id="req-special"><i class="fas fa-times-circle"></i> 1 carácter especial (@$!%*?&)</li>
                    </ul>
                </div>
                
                <div class="error-message" id="passwordError"></div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation">Confirmar Contraseña</label>
                <div class="password-container">
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Repita su contraseña"
                    >
                    <button type="button" class="toggle-password" id="toggleConfirmPassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="error-message" id="confirmError">
                    <i class="fas fa-exclamation-circle"></i> Las contraseñas no coinciden
                </div>
                <div class="valid-feedback" id="confirmSuccess">
                    <i class="fas fa-check-circle"></i> Las contraseñas coinciden
                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('login') }}" class="login-link">
                    <i class="fas fa-arrow-left"></i>
                    Volver al inicio de sesión
                </a>
                <button type="submit" class="submit-button" id="submitBtn">
                    <span id="buttonText">RESTABLECER CONTRASEÑA</span>
                </button>
            </div>
        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elementos del DOM
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const togglePassword = document.getElementById('togglePassword');
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const passwordError = document.getElementById('passwordError');
            const confirmError = document.getElementById('confirmError');
            const confirmSuccess = document.getElementById('confirmSuccess');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('resetForm');
            const buttonText = document.getElementById('buttonText');

            // Ocultar mensajes inicialmente
            confirmError.style.display = 'none';
            confirmSuccess.style.display = 'none';

            // Expresión regular para validar contraseña (mínimo 6 caracteres)
            const passwordRegex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{6,}$/;

            // Función para mostrar/ocultar contraseña
            function setupTogglePassword(button, input) {
                button.addEventListener('click', function() {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    
                    const icon = this.querySelector('i');
                    if (type === 'password') {
                        icon.className = 'fas fa-eye';
                    } else {
                        icon.className = 'fas fa-eye-slash';
                    }
                });
            }

            setupTogglePassword(togglePassword, passwordInput);
            setupTogglePassword(toggleConfirmPassword, confirmInput);

            // Función para validar requisitos de contraseña
            function validatePassword(password) {
                // Validar longitud
                const lengthValid = password.length >= 6;
                updateRequirement('req-length', lengthValid);
                
                // Validar mayúscula
                const uppercaseValid = /[A-Z]/.test(password);
                updateRequirement('req-uppercase', uppercaseValid);
                
                // Validar minúscula
                const lowercaseValid = /[a-z]/.test(password);
                updateRequirement('req-lowercase', lowercaseValid);
                
                // Validar número
                const numberValid = /\d/.test(password);
                updateRequirement('req-number', numberValid);
                
                // Validar carácter especial
                const specialValid = /[@$!%*?&]/.test(password);
                updateRequirement('req-special', specialValid);
                
                return passwordRegex.test(password);
            }

            function updateRequirement(elementId, isValid) {
                const element = document.getElementById(elementId);
                if (element) {
                    const icon = element.querySelector('i');
                    if (isValid) {
                        element.classList.add('valid');
                        icon.className = 'fas fa-check-circle';
                    } else {
                        element.classList.remove('valid');
                        icon.className = 'fas fa-times-circle';
                    }
                }
            }

            // Función para validar coincidencia de contraseñas
            function validatePasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmInput.value;

                if (password && confirmPassword) {
                    if (password === confirmPassword) {
                        confirmInput.classList.remove('is-invalid');
                        confirmInput.classList.add('is-valid');
                        confirmError.style.display = 'none';
                        confirmSuccess.style.display = 'flex';
                        return true;
                    } else {
                        confirmInput.classList.remove('is-valid');
                        confirmInput.classList.add('is-invalid');
                        confirmError.style.display = 'flex';
                        confirmSuccess.style.display = 'none';
                        return false;
                    }
                } else {
                    confirmInput.classList.remove('is-invalid', 'is-valid');
                    confirmError.style.display = 'none';
                    confirmSuccess.style.display = 'none';
                    return false;
                }
            }

            // Función para actualizar estado del botón de enviar
            function updateSubmitButton() {
                const password = passwordInput.value;
                const confirmPassword = confirmInput.value;
                
                const isPasswordValid = password ? validatePassword(password) : false;
                const doPasswordsMatch = password && confirmPassword ? validatePasswordMatch() : false;

                if (password && confirmPassword) {
                    submitBtn.disabled = !(isPasswordValid && doPasswordsMatch);
                } else {
                    submitBtn.disabled = true;
                }
            }

            // Event listeners para validación en tiempo real
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                
                if (password) {
                    const isValid = validatePassword(password);
                    if (!isValid) {
                        passwordInput.classList.add('is-invalid');
                        passwordInput.classList.remove('is-valid');
                        passwordError.innerHTML = '<i class="fas fa-exclamation-circle"></i> La contraseña no cumple con los requisitos';
                        passwordError.style.display = 'flex';
                    } else {
                        passwordInput.classList.remove('is-invalid');
                        passwordInput.classList.add('is-valid');
                        passwordError.style.display = 'none';
                    }
                } else {
                    passwordInput.classList.remove('is-invalid');
                    passwordInput.classList.remove('is-valid');
                    passwordError.style.display = 'none';
                }
                
                updateSubmitButton();
            });

            confirmInput.addEventListener('input', function() {
                validatePasswordMatch();
                updateSubmitButton();
            });

            // Validación del formulario antes de enviar
            form.addEventListener('submit', function(e) {
                const password = passwordInput.value;
                const confirmPassword = confirmInput.value;
                
                // Validar email
                const emailInput = document.getElementById('email');
                if (!emailInput.value.trim()) {
                    e.preventDefault();
                    alert('Por favor, ingrese su correo electrónico.');
                    emailInput.focus();
                    return;
                }
                
                if (!password || !confirmPassword) {
                    e.preventDefault();
                    if (!password) {
                        passwordInput.classList.add('is-invalid');
                        passwordError.innerHTML = '<i class="fas fa-exclamation-circle"></i> La contraseña es requerida';
                        passwordError.style.display = 'flex';
                        passwordInput.focus();
                    }
                    if (!confirmPassword) {
                        confirmInput.classList.add('is-invalid');
                        confirmError.style.display = 'flex';
                        confirmSuccess.style.display = 'none';
                    }
                    return;
                }
                
                const isPasswordValid = validatePassword(password);
                const doPasswordsMatch = validatePasswordMatch();
                
                if (!isPasswordValid || !doPasswordsMatch) {
                    e.preventDefault();
                    
                    if (!isPasswordValid) {
                        passwordInput.classList.add('is-invalid');
                        passwordError.innerHTML = '<i class="fas fa-exclamation-circle"></i> La contraseña no cumple con los requisitos';
                        passwordError.style.display = 'flex';
                        passwordInput.focus();
                    }
                    
                    if (!doPasswordsMatch) {
                        confirmInput.classList.add('is-invalid');
                        confirmError.style.display = 'flex';
                        confirmSuccess.style.display = 'none';
                    }
                    return;
                }
                
                // Mostrar estado de carga
                submitBtn.classList.add('loading');
                buttonText.textContent = 'PROCESANDO...';
            });

            // Si hay errores después del envío, restaurar el botón
            @if($errors->any())
                submitBtn.classList.remove('loading');
                buttonText.textContent = 'RESTABLECER CONTRASEÑA';
                submitBtn.disabled = false;
            @endif

            // Inicializar estado del botón
            updateSubmitButton();
        });
    </script>
</body>
</html>