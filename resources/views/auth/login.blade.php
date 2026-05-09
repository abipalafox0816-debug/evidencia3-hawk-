<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Hawk Hardware</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap');

        :root {
            --naranja: #F26522;
            --naranja-dark: #C94E0F;
            --gris: #2D2D2D;
            --gris-medio: #4A4A4A;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            min-height: 100vh;
            display: flex;
            background: var(--gris);
            overflow: hidden;
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #1a1a1a 0%, #2D2D2D 50%, #3a3a3a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(242,101,34,0.15) 0%, transparent 70%);
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(242,101,34,0.1) 0%, transparent 70%);
        }

        .tools-bg {
            position: absolute;
            font-size: 8rem;
            opacity: 0.04;
            user-select: none;
        }
        .tools-bg:nth-child(1) { top: 10%; left: 5%; transform: rotate(-20deg); }
        .tools-bg:nth-child(2) { top: 50%; right: 10%; transform: rotate(30deg); font-size: 6rem; }
        .tools-bg:nth-child(3) { bottom: 15%; left: 15%; transform: rotate(10deg); font-size: 5rem; }

        .brand {
            text-align: center;
            z-index: 1;
        }

        .brand-logo {
            width: 180px;
            height: 180px;
            background: transparent;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 3rem;
            font-weight: 900;
            color: white;
            text-transform: uppercase;
            letter-spacing: 3px;
            line-height: 1;
        }

        .brand-name span { color: var(--naranja); }

        .brand-tagline {
            color: #888;
            font-size: 0.95rem;
            margin-top: 0.8rem;
            letter-spacing: 1px;
        }

        .stripe-deco {
            width: 60px;
            height: 4px;
            background: var(--naranja);
            margin: 1.5rem auto 0;
            border-radius: 2px;
        }

        .right-panel {
            width: 440px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            box-shadow: -20px 0 60px rgba(0,0,0,0.3);
        }

        .login-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--gris);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.3rem;
        }

        .login-subtitle {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-group { margin-bottom: 1.2rem; }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.82rem;
            color: var(--gris-medio);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            color: #ccc;
        }

        input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 2px solid #e8e8e8;
            border-radius: 10px;
            font-family: 'Barlow', sans-serif;
            font-size: 0.95rem;
            transition: all 0.2s;
            background: #fafafa;
        }

        input:focus {
            outline: none;
            border-color: var(--naranja);
            background: white;
            box-shadow: 0 0 0 4px rgba(242,101,34,0.08);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--naranja);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 0.5rem;
        }

        .btn-login:hover {
            background: var(--naranja-dark);
            box-shadow: 0 8px 30px rgba(242,101,34,0.35);
            transform: translateY(-1px);
        }

        .btn-login:active { transform: translateY(0); }

        .error-msg {
            background: #fff0ee;
            border-left: 4px solid #dc3545;
            padding: 10px 14px;
            border-radius: 0 8px 8px 0;
            color: #721c24;
            font-size: 0.88rem;
            margin-bottom: 1.2rem;
            font-weight: 500;
        }

        .footer-login {
            margin-top: 2rem;
            text-align: center;
            color: #bbb;
            font-size: 0.82rem;
        }

        .footer-login strong { color: var(--naranja); }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="left-panel">
        <span class="tools-bg">🔨</span>
        <span class="tools-bg">⚙️</span>
        <span class="tools-bg">🔧</span>

        <div class="brand">
            <div class="brand-logo">
                <img src="{{ asset('images/hawk-logo.jpg.jpeg') }}" alt="Hawk Hardware">
            </div>
            <div class="brand-name"><span>Hawk Hardware</span></div>
            <div class="brand-tagline">Todo para tu obra y hogar</div>
            <div class="stripe-deco"></div>
        </div>
    </div>

    <div class="right-panel">
        <div class="login-title">Bienvenido</div>
        <div class="login-subtitle">Ingresa tus credenciales para continuar</div>

        @if($errors->any())
            <div class="error-msg">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        @if(session('error'))
            <div class="error-msg">
                ❌ {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Número de Usuario</label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input
                        type="text"
                        name="user_number"
                        placeholder="Ej: 12345"
                        value="{{ old('user_number') }}"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn-login">Iniciar Sesión →</button>
        </form>

        <div class="footer-login">
            <strong>Hawk Hardware</strong> · Sistema de gestión interna
        </div>
    </div>

</body>
</html>