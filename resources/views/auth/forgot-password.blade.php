<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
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

        .forgot-container {
            width: 100%;
            max-width: 460px;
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

        .forgot-header {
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

        .info-text {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 24px;
            text-align: center;
            background-color: var(--gray-light);
            padding: 16px;
            border-radius: 8px;
        }

        .forgot-form {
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

        .submit-button:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
        }

        .submit-button:active {
            transform: translateY(0);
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

        .status-message.success {
            background-color: rgba(5, 150, 105, 0.05);
            color: var(--success);
            border-color: rgba(5, 150, 105, 0.1);
        }

        .status-message.error {
            background-color: rgba(220, 38, 38, 0.05);
            color: var(--accent);
            border-color: rgba(220, 38, 38, 0.1);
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

        @media (max-width: 480px) {
            .forgot-container {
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

            .info-text {
                font-size: 13px;
            }
        }

        /* Animación sutil de entrada */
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

        .forgot-container {
            animation: fadeIn 0.4s ease-out;
        }

        /* Efecto de carga para el botón */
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

        /* Mejora de accesibilidad para focus */
        .submit-button:focus,
        .login-link:focus {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        .register-button {
            width: 100%;
            padding: 14px;
            background-color: white;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 12px;
            letter-spacing: 0.025em;
        }

        .register-button:hover {
            background-color: var(--primary-light);
            transform: translateY(-1px);
        }

        .register-button.loading {
            pointer-events: none;
            position: relative;
            color: transparent;
        }

        .register-button.loading::after {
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

        .register-button.loading::after {
            border-top-color: var(--primary);
        }
        
    </style>
</head>
<body>
    <div class="forgot-container">
        <!-- Session Status -->
        {{-- <div class="status-message" id="statusMessage">
            <x-auth-session-status :status="session('status')" />
        </div> --}}

        <div class="forgot-header">
            <h1 class="brand-title">RECUPERAR CONTRASEÑA</h1>
        </div>

        <div class="info-text">
            ¿Olvidaste tu contraseña? No hay problema. Indícanos tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="forgot-form" id="forgotForm">
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                <div class="error-message">
                    <x-input-error :messages="$errors->get('email')" />
                        <div class="error-message" id="passwordError">
                            <x-auth-session-status :status="session('status')" />    
                        </div>
                </div>
                
            </div>

            <div class="form-footer">
                <a href="{{ route('login') }}" class="login-link">Volver al inicio de sesión</a>
                <button type="submit" class="submit-button">ENVIAR ENLACE</button>
            </div>
        </form>

        <div class="forgot-form" style="text-align: center;">
            <a href="{{ route('sms-recovery') }}" class="register-button" id="registerRedirect">
                <span id="registerButtonText">RECUPERAR MEDIANTE CÓDIGO SMS</span>
            </a>
        </div>

    </div>
</body>
</html>