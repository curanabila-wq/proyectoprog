{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    ...
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi Aplicación</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        
        /* --- ESTILOS DE LA BARRA LATERAL (Sidebar) --- */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px; /* Ancho de la barra */
            padding-top: 1rem;
            background-color: #212529; /* Color oscuro */
            z-index: 1000;
        }

        .sidebar .nav-link {
            font-size: 1.1rem;
            color: #adb5bd; /* Color de enlaces */
            padding: 0.75rem 1.5rem;
            transition: all 0.2s ease-in-out;
        }
        
        /* Tu idea de "colores azules" */
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            color: #ffffff; /* Texto blanco */
            background-color: #0d6efd; /* Fondo azul */
            border-radius: 0 50px 50px 0; /* Bordes redondeados */
        }

        .sidebar .profile-section {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #495057;
            margin-bottom: 1rem;
            color: white;
            display: flex;
            align-items: center;
        }
        .sidebar .profile-section img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
        }
        
        /* --- ESTILOS DEL CONTENIDO PRINCIPAL --- */
        .main-content {
            margin-left: 250px; /* Mismo ancho que la sidebar */
            padding: 0;
            width: calc(100% - 250px);
        }
        
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 0.75rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .topbar .logo-text {
            font-size: 1.5rem;
            font-weight: bold;
            color: #343a40;
        }
        
        /* Estilo para el botón de "X" (Logout) */
        .btn-logout {
            font-size: 1.5rem;
            color: #6c757d;
            background: none;
            border: none;
        }
        .btn-logout:hover {
            color: #dc3545; /* Rojo al pasar el mouse */
        }
        
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column p-0">
        
        {{-- "Perfil y foto" --}}
        <div class="profile-section">
            <img src="https://via.placeholder.com/50" alt="Foto de perfil">
            <div>
                <h5 class="mb-0">{{ Auth::user()->Nombre }}</h5>
                <small>{{ Auth::user()->correo }}</small>
            </div>
        </div>

        {{-- Menú de navegación --}}
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item">
                {{-- Usamos request()->is() para saber qué página está activa --}}
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Analítica
                </a>
            </li>
            <li class="nav-item">
                {{-- "Ver Gastos" (enlazará a una futura página de gastos) --}}
                <a class="nav-link {{ request()->is('gastos*') ? 'active' : '' }}" href="{{ route('gastos.index') }}">
                    <i class="bi bi-wallet2 me-2"></i>
                    Ver Gastos
                </a>
            </li>
            <li class="nav-item">
               <a class="nav-link {{ request()->is('ingresos*') ? 'active' : '' }}" href="{{ route('ingresos.index') }}">
                    <i class="bi bi-cash-stack me-2"></i>
                    Ver Ingresos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('categorias') ? 'active' : '' }}" href="{{ route('catgastos.index') }}">
                    <i class="bi bi-tags-fill me-2"></i>
                    Categorías
                </a>
            </li>
           
            {{-- NUEVO ENLACE --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->is('formas-de-pago') ? 'active' : '' }}" href="{{ route('formasdepago.index') }}">
                    <i class="bi bi-credit-card-fill me-2"></i>
                    Formas de Pago
                </a>
            </li>
            <li class="nav-item">
    <a class="nav-link" href="{{ route('comparativa.index') }}">
        <i class="bi bi-graph-up me-1"></i>
        Comparativa
    </a>
</li>
        </ul>

       {{-- "Configuración" (al final) --}}
<ul class="nav flex-column mt-auto mb-3">
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="configDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="bi bi-gear-fill me-2"></i>
      Configuración
    </a>
    <ul class="dropdown-menu" aria-labelledby="configDropdown">
      <li>
        <a class="dropdown-item text-danger" href="{{ route('logout') }}">
          <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
        </a>
      </li>
      <li>
         <a class="dropdown-item" href="{{ route('backup') }}">
          <i class="bi bi-database-fill me-2"></i> Generar Copia de Seguridad (.SQL)
         </a>
      </li>
      <li>
         <a class="dropdown-item" href="{{ route('backup.json') }}">
          <i class="bi bi-file-earmark-code-fill me-2"></i> Generar Copia de Seguridad (.JSON)
         </a>
      </li>
    </ul>
  </li>
</ul>
    </div>
    
    <div class="main-content">

        <nav class="topbar shadow-sm">
            
            {{-- "nombre y logo" --}}
            <span class="logo-text">
                <i class="bi bi-currency-exchange text-success"></i>
                Gestor de Gastos
            </span>

            
        </nav>

        <main class="container-fluid p-4">
            @yield('content')
        </main>
        
        <footer class="text-center p-3 mt-4 border-top">
            <p class="text-muted small mb-0">
                &copy; {{ date('Y') }} Tu Empresa | Contacto | Leyes y Privacidad
            </p>
        </footer>
    </div>
    
    ...
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toast-message-body">
                </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

@stack('scripts')
{{-- ... (Tu stack de scripts) ... --}}
    @stack('scripts')

    {{-- ¡AÑADE ESTA LÍNEA! --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>