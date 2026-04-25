<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación SMS - Sistema de Inscripciones - UTS</title>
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

        .verification-container {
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

        .verification-header {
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

        .verification-form {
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

        .phone-prefix {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-weight: 600;
            pointer-events: none;
            background: var(--gray-light);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }

        .phone-input {
            padding-left: 70px !important;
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
            margin-top: 8px;
            letter-spacing: 0.025em;
        }

        .submit-button:hover {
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
            transform: none;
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

        .success-message {
            color: var(--success);
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .success-message i {
            font-size: 14px;
        }

        .info-message {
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

        .info-message i {
            font-size: 18px;
        }

        .code-display {
            background-color: var(--gray-light);
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
            text-align: center;
            border: 1px solid var(--gray-border);
        }

        .code-display p {
            color: var(--dark);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .code-display .code-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 4px;
            font-family: monospace;
        }

        .divider {
            position: relative;
            text-align: center;
            margin: 20px 0;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--gray-border);
        }

        .divider span {
            position: relative;
            background: white;
            padding: 0 15px;
            color: var(--gray);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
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

        .timer-text {
            font-size: 13px;
            color: var(--gray);
            text-align: center;
            margin-top: 12px;
        }

        .resend-button {
            background: none;
            border: none;
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            text-decoration: underline;
            margin-left: 5px;
        }

        .resend-button:hover {
            color: var(--primary-dark);
        }

        @media (max-width: 480px) {
            .verification-container {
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

        .verification-container {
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
    </style>
</head>
<body>
    <div class="verification-container">
        <div class="verification-header">
            <h1 class="brand-title">VERIFICACIÓN SMS</h1>
        </div>

        <!-- Mostrar código SMS simulado -->
        @if(session('code'))
            <div class="code-display">
                <p><i class="fas fa-sms"></i> Código de verificación (simulado)</p>
                <div class="code-value">{{ session('code') }}</div>
                <small class="timer-text">Este código expirará en 5 minutos</small>
            </div>
        @endif

        @if(session('success'))
            <div class="info-message" style="background-color: rgba(5, 150, 105, 0.05); color: var(--success); border-color: rgba(5, 150, 105, 0.1);">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="info-message" style="background-color: rgba(220, 38, 38, 0.05); color: var(--accent); border-color: rgba(220, 38, 38, 0.1);">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Formulario 1: Enviar código SMS -->
        <form method="POST" action="/sms-send" class="verification-form" id="sendSmsForm">
            @csrf
            
            <div class="form-group">
                <label for="send_phone">Número de Teléfono</label>
                <div class="input-container">
                    <span class="phone-prefix">+52</span>
                    <input 
                        id="send_phone" 
                        type="tel" 
                        name="phone" 
                        value="{{ old('phone') }}" 
                        required 
                        autocomplete="off"
                        placeholder="55 1234 5678"
                        class="phone-input"
                        maxlength="14"
                    >
                    <div class="input-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                </div>
                <div class="error-message" id="sendPhoneError"></div>
                @error('phone')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="submit-button" id="sendSmsBtn">
                <span id="sendSmsText">ENVIAR CÓDIGO SMS</span>
            </button>
        </form>

        <div class="divider">
            <span>o</span>
        </div>

        <!-- Formulario 2: Verificar código -->
        <form method="POST" action="/sms-verify" class="verification-form" id="verifySmsForm">
            @csrf
            
            <div class="form-group">
                <label for="verify_phone">Número de Teléfono</label>
                <div class="input-container">
                    <span class="phone-prefix">+52</span>
                    <input 
                        id="verify_phone" 
                        type="tel" 
                        name="phone" 
                        value="{{ old('phone') }}" 
                        required 
                        autocomplete="off"
                        placeholder="55 1234 5678"
                        class="phone-input"
                        maxlength="14"
                    >
                    <div class="input-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                </div>
                <div class="error-message" id="verifyPhoneError"></div>
            </div>

            <div class="form-group">
                <label for="code">Código de Verificación</label>
                <div class="input-container">
                    <input 
                        id="code" 
                        type="text" 
                        name="code" 
                        required 
                        autocomplete="off"
                        placeholder="Ingrese el código de 6 dígitos"
                        maxlength="6"
                        pattern="[0-9]{6}"
                    >
                    <div class="input-icon">
                        <i class="fas fa-key"></i>
                    </div>
                </div>
                <div class="error-message" id="codeError"></div>
                @error('code')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="submit-button" id="verifySmsBtn">
                <span id="verifySmsText">VERIFICAR CÓDIGO</span>
            </button>
        </form>

        <div class="security-notice">
            <i class="fas fa-shield-alt"></i>
            Sistema seguro - Te enviaremos un código SMS para verificar tu identidad
        </div>
    </div>

    <script>
        // Función para formatear teléfono
        function formatPhoneNumber(value) {
            let numbers = value.replace(/\D/g, '');
            if (numbers.length > 10) {
                numbers = numbers.slice(0, 10);
            }
            
            let formatted = '';
            if (numbers.length > 0) {
                formatted = numbers.slice(0, 2);
                if (numbers.length >= 3) {
                    formatted += ' ' + numbers.slice(2, 6);
                }
                if (numbers.length >= 7) {
                    formatted += ' ' + numbers.slice(6, 10);
                }
            }
            return formatted;
        }

        // Función para validar teléfono
        function validatePhone(phoneInput, errorElement) {
            let phoneValue = phoneInput.value.trim();
            const cleanPhone = phoneValue.replace(/[\s-]/g, '');
            
            if (cleanPhone.length === 0) {
                errorElement.innerHTML = '<i class="fas fa-exclamation-circle"></i> El número de teléfono es obligatorio';
                phoneInput.style.borderColor = 'var(--accent)';
                return false;
            }
            
            if (!/^\d+$/.test(cleanPhone)) {
                errorElement.innerHTML = '<i class="fas fa-exclamation-circle"></i> El teléfono solo debe contener números';
                phoneInput.style.borderColor = 'var(--accent)';
                return false;
            }
            
            if (cleanPhone.length !== 10) {
                errorElement.innerHTML = '<i class="fas fa-exclamation-circle"></i> El número debe tener 10 dígitos (ejemplo: 5512345678)';
                phoneInput.style.borderColor = 'var(--accent)';
                return false;
            }
            
            errorElement.innerHTML = '';
            phoneInput.style.borderColor = 'var(--gray-border)';
            return true;
        }

        // Configurar validación para ambos campos de teléfono
        const sendPhoneInput = document.getElementById('send_phone');
        const verifyPhoneInput = document.getElementById('verify_phone');
        const sendPhoneError = document.getElementById('sendPhoneError');
        const verifyPhoneError = document.getElementById('verifyPhoneError');

        function setupPhoneValidation(phoneInput, errorElement) {
            if (!phoneInput) return;
            
            phoneInput.addEventListener('input', function(e) {
                let formatted = formatPhoneNumber(e.target.value);
                e.target.value = formatted;
                validatePhone(phoneInput, errorElement);
            });
            
            phoneInput.addEventListener('blur', function() {
                validatePhone(phoneInput, errorElement);
            });
            
            if (phoneInput.value) {
                phoneInput.value = formatPhoneNumber(phoneInput.value);
            }
        }

        setupPhoneValidation(sendPhoneInput, sendPhoneError);
        setupPhoneValidation(verifyPhoneInput, verifyPhoneError);

        // Validar código (solo números, 6 dígitos)
        const codeInput = document.getElementById('code');
        const codeError = document.getElementById('codeError');

        if (codeInput) {
            codeInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 6) {
                    value = value.slice(0, 6);
                }
                e.target.value = value;
                
                if (value.length === 6) {
                    codeError.innerHTML = '';
                    codeInput.style.borderColor = 'var(--gray-border)';
                }
            });
            
            codeInput.addEventListener('blur', function() {
                const value = this.value;
                if (value && value.length !== 6) {
                    codeError.innerHTML = '<i class="fas fa-exclamation-circle"></i> El código debe tener 6 dígitos';
                    codeInput.style.borderColor = 'var(--accent)';
                } else {
                    codeError.innerHTML = '';
                    codeInput.style.borderColor = 'var(--gray-border)';
                }
            });
        }

        // Manejo del envío del formulario de SMS
        const sendSmsForm = document.getElementById('sendSmsForm');
        if (sendSmsForm) {
            sendSmsForm.addEventListener('submit', function(e) {
                const isValid = validatePhone(sendPhoneInput, sendPhoneError);
                
                if (!isValid) {
                    e.preventDefault();
                    sendPhoneInput.focus();
                    return;
                }
                
                // Limpiar espacios y concatenar +52
                const cleanDigits = sendPhoneInput.value.replace(/\s/g, '');
                sendPhoneInput.value = '+52' + cleanDigits;
                
                const button = document.getElementById('sendSmsBtn');
                const buttonText = document.getElementById('sendSmsText');
                button.classList.add('loading');
                buttonText.textContent = 'ENVIANDO...';
            });
        }

        // Manejo del envío del formulario de verificación
        const verifySmsForm = document.getElementById('verifySmsForm');
        if (verifySmsForm) {
            verifySmsForm.addEventListener('submit', function(e) {
                const isPhoneValid = validatePhone(verifyPhoneInput, verifyPhoneError);
                let isCodeValid = true;
                
                const code = codeInput.value;
                if (!code || code.length !== 6) {
                    isCodeValid = false;
                    codeError.innerHTML = '<i class="fas fa-exclamation-circle"></i> El código debe tener 6 dígitos';
                    codeInput.style.borderColor = 'var(--accent)';
                } else {
                    codeError.innerHTML = '';
                    codeInput.style.borderColor = 'var(--gray-border)';
                }
                
                if (!isPhoneValid || !isCodeValid) {
                    e.preventDefault();
                    if (!isPhoneValid) sendPhoneInput.focus();
                    else if (!isCodeValid) codeInput.focus();
                    return;
                }
                
                // Limpiar espacios y concatenar +52
                const cleanDigits = verifyPhoneInput.value.replace(/\s/g, '');
                verifyPhoneInput.value = '+52' + cleanDigits;
                
                const button = document.getElementById('verifySmsBtn');
                const buttonText = document.getElementById('verifySmsText');
                button.classList.add('loading');
                buttonText.textContent = 'VERIFICANDO...';
            });
        }

        // Restaurar botones si hay errores
        @if($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                const sendBtn = document.getElementById('sendSmsBtn');
                const verifyBtn = document.getElementById('verifySmsBtn');
                const sendText = document.getElementById('sendSmsText');
                const verifyText = document.getElementById('verifySmsText');
                
                if (sendBtn) {
                    sendBtn.classList.remove('loading');
                    sendText.textContent = 'ENVIAR CÓDIGO SMS';
                }
                if (verifyBtn) {
                    verifyBtn.classList.remove('loading');
                    verifyText.textContent = 'VERIFICAR CÓDIGO';
                }
            });
        @endif
    </script>
</body>
</html>