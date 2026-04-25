<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Inscripciones - UTS</title>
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
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--gray-border);
            padding: 1rem 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo img {
            height: 45px;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-name {
            color: var(--dark);
            font-weight: 600;
            font-size: 14px;
        }

        .logout-btn {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background-color: #b91c1c;
            transform: translateY(-1px);
        }

        /* Dashboard Container */
        .dashboard-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .dashboard-card {
            background: white;
            border-radius: 12px;
            box-shadow: 
                0 4px 6px -1px rgba(0, 0, 0, 0.05),
                0 10px 15px -3px rgba(0, 0, 0, 0.08),
                0 0 0 1px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            padding: 48px 40px;
            text-align: center;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(5, 150, 105, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .success-icon i {
            font-size: 40px;
            color: var(--success);
        }

        .dashboard-title {
            color: var(--dark);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .dashboard-message {
            color: var(--gray);
            font-size: 16px;
            margin-bottom: 8px;
        }

        .user-info {
            background: var(--gray-light);
            border-radius: 8px;
            padding: 16px;
            margin: 24px 0;
        }

        .user-info p {
            color: var(--dark);
            font-size: 14px;
            margin: 8px 0;
        }

        .user-info i {
            color: var(--primary);
            margin-right: 8px;
            width: 20px;
        }

        .security-notice {
            text-align: center;
            margin-top: 24px;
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

        .dashboard-card {
            animation: fadeIn 0.4s ease-out;
        }

        @media (max-width: 480px) {
            .dashboard-container {
                padding: 40px 16px;
            }
            
            .dashboard-card {
                padding: 32px 24px;
            }
            
            .dashboard-title {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="logo">
                <img src="{{asset('img/LOGO_UTS_PNG.png')}}" alt="Logo UTS">
            </div>
            <div class="user-menu">
                <span class="user-name">
                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="dashboard-card">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h1 class="dashboard-title">¡Bienvenido!</h1>
            <p class="dashboard-message">Has iniciado sesión correctamente</p>
            
            <div class="user-info">
                <p><i class="fas fa-user"></i> <strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> {{ Auth::user()->email }}</p>
                @if(Auth::user()->phone)
                    <p><i class="fas fa-phone"></i> <strong>Teléfono:</strong> {{ Auth::user()->phone }}</p>
                @endif
            </div>

        </div>
    </div>
</body>
</html>