<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Moon Vibes' }}</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/mystyle.css') }}">
    @endif

    <style>
        body { background-color: #0a0a0c; color: #e0e0e0; font-family: 'Segoe UI', sans-serif; padding-top: 80px; }
        .navbar-custom { background: rgba(10, 10, 12, 0.9) !important; backdrop-filter: blur(15px); border-bottom: 1px solid rgba(123, 44, 191, 0.2); height: 70px; }
        .logo-nav { height: 45px; margin-right: 12px; }
        .neon-text { color: #fff; font-weight: bold; text-shadow: 0 0 10px #7b2cbf; letter-spacing: 1px; }
        .offcanvas { background-color: #121214 !important; border-left: 2px solid #7b2cbf !important; width: 320px !important; }
        .nav-link { color: #e0e0e0 !important; padding: 12px 25px !important; transition: all 0.3s ease; display: flex; align-items: center; }
        .nav-link:hover { color: #7b2cbf !important; background: rgba(123, 44, 191, 0.05); }
        .submenu-header { cursor: pointer; font-size: 0.85rem; color: #7b2cbf !important; padding: 15px 25px 5px 25px !important; display: flex; justify-content: space-between; }
        .sub-container { display: none; background: rgba(123, 44, 191, 0.03); border-left: 3px solid #7b2cbf; margin: 0 10px; border-radius: 0 10px 10px 0; }
        .ps-5-custom { padding-left: 50px !important; font-size: 0.9rem; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-custom fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img class="logo-nav" src="{{ asset('images/tienda/logo.png') }}" alt="logo">
                <span class="neon-text text-uppercase">Moon Vibes</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="menuPrincipal">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title neon-text">MENÚ</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        
        <div class="offcanvas-body p-0">
            <div class="navbar-nav w-100">
                <a class="nav-link" href="{{ url('/') }}">
                    <i class="bi bi-house-door me-2"></i> Inicio
                </a>

                <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="text-secondary small">Bienvenido, {{ Auth::user()->name }}</span>
                    
                    <form action="{{ url('/logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            Cerrar Sesión
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ url('/login') }}" class="btn btn-sm text-white" style="border: 1px solid #7b2cbf;">
                        Iniciar Sesión
                    </a>
                    <a href="{{ url('/register') }}" class="btn btn-sm text-white" style="background-color: #7b2cbf;">
                        Registrarse
                    </a>
                @endguest
            </div>

                <div class="nav-item">
                    <div class="nav-link submenu-header fw-bold text-uppercase" onclick="toggleMenu('prodCol')">
                        PRODUCTOS <i class="bi bi-chevron-down"></i>
                    </div>
                    <div id="prodCol" class="sub-container">
                        <a class="nav-link ps-5-custom" href="{{ url('/productos') }}"><i class="bi bi-vinyl me-2"></i> Listado</a>
                        <a class="nav-link ps-5-custom" href="{{ url('/productos/insertar') }}"><i class="bi bi-plus-circle me-2"></i> Nuevo</a>
                    </div>
                </div>

                <div class="nav-item">
                    <div class="nav-link submenu-header fw-bold text-uppercase" onclick="toggleMenu('pedCol')">
                        PEDIDOS <i class="bi bi-chevron-down"></i>
                    </div>
                    <div id="pedCol" class="sub-container">
                        <a class="nav-link ps-5-custom" href="{{ url('/pedidos') }}"><i class="bi bi-cart4 me-2"></i> Ver Todos</a>
                        <a class="nav-link ps-5-custom" href="{{ url('/pedidos/insertar') }}"><i class="bi bi-plus-circle me-2"></i> Crear Pedido</a>
                    </div>
                </div>

                <div class="nav-item">
                    <div class="nav-link submenu-header fw-bold text-uppercase" onclick="toggleMenu('comCol')">
                        COMUNIDAD <i class="bi bi-chevron-down"></i>
                    </div>
                    <div id="comCol" class="sub-container">
                        <a class="nav-link ps-5-custom" href="{{ url('/usuarios') }}"><i class="bi bi-people me-2"></i> Miembros</a>
                        <a class="nav-link ps-5-custom" href="{{ url('/usuarios/insertar') }}"><i class="bi bi-person-plus me-2"></i> Registrar</a>
                    </div>
                </div>

                <div class="nav-item">
                    <div class="nav-link submenu-header fw-bold text-uppercase" onclick="toggleMenu('formCol')">
                        FORMATOS <i class="bi bi-chevron-down"></i>
                    </div>
                    <div id="formCol" class="sub-container">
                        <a class="nav-link ps-5-custom" href="{{ url('/formatos') }}"><i class="bi bi-layers me-2"></i> Ver Formatos</a>
                        <a class="nav-link ps-5-custom" href="{{ url('/formatos/insertar') }}"><i class="bi bi-plus-circle me-2"></i> Agregar</a>
                    </div>
                </div>

                <div class="nav-item">
                    <div class="nav-link submenu-header fw-bold text-uppercase" onclick="toggleMenu('estCol')">
                        ESTADOS <i class="bi bi-chevron-down"></i>
                    </div>
                    <div id="estCol" class="sub-container">
                        <a class="nav-link ps-5-custom" href="{{ url('/estados') }}"><i class="bi bi-clipboard-check me-2"></i> Ver Estados</a>
                        <a class="nav-link ps-5-custom" href="{{ url('/estados/insertar') }}"><i class="bi bi-plus-circle me-2"></i> Agregar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="py-5 text-center mt-5">
        <div class="container">
            <p class="mb-1 text-white"><strong>Diseñado por:</strong> Manu Gtz</p>
            <p class="text-secondary mb-0">© 2026 Moon Vibes - León, Gto.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleMenu(id) {
            var menu = document.getElementById(id);
            // Cerramos otros menús abiertos para que se vea ordenado (opcional)
            document.querySelectorAll('.sub-container').forEach(function(el) {
                if(el.id !== id) el.style.display = 'none';
            });
            
            if (menu.style.display === "block") {
                menu.style.display = "none";
            } else {
                menu.style.display = "block";
            }
        }
    </script>
</body>
</html>