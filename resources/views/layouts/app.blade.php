<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hawk Hardware')</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap');

        :root {
            --naranja: #F26522;
            --naranja-dark: #C94E0F;
            --naranja-light: #FF8C42;
            --gris: #2D2D2D;
            --gris-medio: #4A4A4A;
            --gris-claro: #E8E8E8;
            --gris-fondo: #F5F5F5;
            --blanco: #FFFFFF;
            --sombra: 0 4px 20px rgba(0,0,0,0.12);
            --sombra-hover: 0 8px 30px rgba(242,101,34,0.25);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--gris-fondo);
            color: var(--gris);
            min-height: 100vh;
        }

        nav {
            background: var(--gris);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .nav-logo img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

        .nav-logo-text {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--naranja);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-links a {
            color: #ccc;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.2s;
            letter-spacing: 0.5px;
        }

        .nav-links a:hover { color: var(--naranja); }
        .nav-links a.active { color: var(--naranja); }

        .btn-logout {
            background: var(--naranja);
            color: white !important;
            padding: 6px 16px;
            border-radius: 6px;
            font-weight: 600 !important;
            transition: background 0.2s !important;
        }

        .btn-logout:hover { background: var(--naranja-dark) !important; }

        .badge-carrito {
            background: var(--naranja);
            color: white;
            border-radius: 50%;
            font-size: 0.7rem;
            padding: 2px 6px;
            margin-left: 4px;
            font-weight: 700;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 8px;
            font-family: 'Barlow', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
            letter-spacing: 0.3px;
        }

        .btn-primary { background: var(--naranja); color: white; }
        .btn-primary:hover { background: var(--naranja-dark); box-shadow: var(--sombra-hover); transform: translateY(-1px); }
        .btn-secondary { background: var(--gris); color: white; }
        .btn-secondary:hover { background: var(--gris-medio); }
        .btn-outline { background: transparent; border: 2px solid var(--naranja); color: var(--naranja); }
        .btn-outline:hover { background: var(--naranja); color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #b02a37; }
        .btn-sm { padding: 6px 14px; font-size: 0.82rem; }

        .card { background: white; border-radius: 12px; box-shadow: var(--sombra); overflow: hidden; }
        .card-header { background: var(--gris); color: white; padding: 1rem 1.5rem; font-family: 'Barlow Condensed', sans-serif; font-size: 1.2rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; display: flex; align-items: center; justify-content: space-between; }
        .card-body { padding: 1.5rem; }

        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 1rem; font-weight: 500; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }

        table { width: 100%; border-collapse: collapse; }
        th { background: var(--gris); color: white; padding: 12px 16px; text-align: left; font-family: 'Barlow Condensed', sans-serif; font-size: 0.95rem; letter-spacing: 1px; text-transform: uppercase; }
        td { padding: 12px 16px; border-bottom: 1px solid var(--gris-claro); }
        tr:hover td { background: #fdf3ee; }

        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem; color: var(--gris-medio); }
        input, select, textarea { width: 100%; padding: 10px 14px; border: 2px solid var(--gris-claro); border-radius: 8px; font-family: 'Barlow', sans-serif; font-size: 0.95rem; transition: border-color 0.2s; background: white; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--naranja); }

        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; }
        .page-title { font-family: 'Barlow Condensed', sans-serif; font-size: 2rem; font-weight: 900; color: var(--gris); text-transform: uppercase; letter-spacing: 1px; }
        .page-title span { color: var(--naranja); }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-pendiente { background: #fff3cd; color: #856404; }
        .badge-procesando { background: #cce5ff; color: #004085; }
        .badge-completado { background: #d4edda; color: #155724; }
        .badge-cancelado { background: #f8d7da; color: #721c24; }

        .stripe { height: 4px; background: linear-gradient(90deg, var(--naranja), var(--naranja-light), var(--naranja-dark)); }
    </style>
    @yield('styles')
</head>
<body>
    <div class="stripe"></div>
    <nav>
        <a href="/" class="nav-logo">
            <img src="{{ asset('images/hawk-logo.jpg.jpeg') }}" alt="Hawk Hardware">
            <span class="nav-logo-text">Hawk Hardware</span>
        </a>
        <div class="nav-links">
            @auth
                @if(auth()->user()->role === 'Admin')
                    <a href="{{ route('orders.index') }}">Pedidos</a>
                    <a href="{{ route('catalog.index') }}">Catálogo</a>
                    <a href="{{ route('users.index') }}">Usuarios</a>
                    <a href="{{ route('historyb.index') }}">Historial</a>
                @else
                    <a href="{{ route('catalog.index') }}">Catálogo</a>
                    <a href="{{ route('orders.index') }}">
                        🛒 Mi Carrito
                        @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                        @if($cartCount > 0)
                            <span class="badge-carrito">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('historyb.index') }}">Mis Compras</a>
                @endif
                <span style="color:#666; font-size:0.85rem;">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout" style="background:var(--naranja);color:white;border:none;padding:6px 16px;border-radius:6px;font-weight:600;cursor:pointer;font-family:'Barlow',sans-serif;">
                        Salir
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @yield('scripts')
</body>
</html>