<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Nóminas - Magisterio') | Nóminas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #0f766e;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            padding: 20px;
            color: white;
            overflow-y: auto;
        }
        
        .sidebar .brand {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 30px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
            padding-bottom: 15px;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            margin-bottom: 10px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white;
            font-weight: bold;
        }
        
        .content-wrapper {
            margin-left: 250px;
            padding: 30px;
        }
        
        .topbar {
            background: white;
            padding: 15px 30px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: -30px -30px 30px -30px;
            margin-bottom: 30px;
        }
        
        .topbar h1 {
            margin: 0;
            color: var(--primary-color);
            font-size: 24px;
        }
        
        .topbar-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            border: none;
            padding: 15px 20px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #1e3a8a;
            border-color: #1e3a8a;
        }
        
        .badge-success {
            background-color: #10b981;
        }
        
        .badge-danger {
            background-color: #ef4444;
        }
        
        .badge-warning {
            background-color: #f59e0b;
        }
        
        .badge-info {
            background-color: #06b6d4;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table thead {
            background-color: #f3f4f6;
        }
        
        .table th {
            color: var(--primary-color);
            font-weight: 600;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .form-label {
            color: #374151;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 64, 175, 0.25);
        }
        
        .alert {
            border: none;
            border-radius: 10px;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .dashboard-card h3 {
            color: var(--primary-color);
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .dashboard-card p {
            color: #6b7280;
            margin: 0;
        }
        
        .spinner-border {
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                min-height: auto;
            }
            
            .content-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <i class="bi bi-calculator"></i> Nóminas
        </div>
        
        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}">
                <i class="bi bi-house"></i> Dashboard
            </a>
            
            @php
                $empleado = App\Models\Empleado::where('user_id', auth()->id())->first();
                $usuario = auth()->user();
            @endphp
            
            @if($empleado)
                <!-- EMPLEADO - Solo ve sus comprobantes -->
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="bi bi-receipt"></i> Mis Comprobantes
                </a>
            @elseif($usuario->tieneRol('Administrador'))
                <!-- ADMINISTRADOR - Acceso total -->
                <a href="{{ route('empleados.index') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'empleados') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Gestionar Empleados
                </a>
                <a href="{{ route('nomina.index') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'nomina') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Procesar Nóminas
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-sliders"></i> Configurar Parámetros
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-bar-chart"></i> Reportes
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-clock-history"></i> Auditoría
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-people-fill"></i> Gestionar Usuarios
                </a>
            @elseif($usuario->tieneRol('RRHH'))
                <!-- RRHH - Gestiona personal y nómina -->
                <a href="{{ route('empleados.index') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'empleados') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Gestionar Empleados
                </a>
                <a href="{{ route('nomina.index') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'nomina') ? 'active' : '' }}">
                    <i class="bi bi-calculator"></i> Procesar Nómina
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-sliders"></i> Parámetros Salariales
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-file-text"></i> Reportes de Nómina
                </a>
            @elseif($usuario->tieneRol('Finanzas'))
                <!-- FINANZAS - Autoriza pagos y genera SIGEP -->
                <a href="{{ route('nomina.index') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'nomina') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i> Revisar Nóminas
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-check-circle"></i> Autorizar Pagos
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-download"></i> Generar SIGEP
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Reportes Financieros
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-clock-history"></i> Auditoría de Pagos
                </a>
            @elseif($usuario->tieneRol('Auditor'))
                <!-- AUDITOR - Solo consulta y revisa -->
                <a href="{{ route('nomina.index') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'nomina') ? 'active' : '' }}">
                    <i class="bi bi-search"></i> Consultar Nóminas
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-clipboard-check"></i> Auditoría Operativa
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-graph-up"></i> Reportes de Control
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-file-earmark-pdf"></i> Evidencia Documental
                </a>
            @endif
            
            @if(auth()->check())
            <hr style="border-color: rgba(255,255,255,0.1); margin: 20px 0;">
            
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="nav-link" style="border: none; background: none; cursor: pointer; width: 100%; text-align: left;">
                    <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                </button>
            </form>
            @endif
        </nav>
    </div>
    
    <div class="content-wrapper">
        <div class="topbar">
            <h1>@yield('title', 'Sistema de Nóminas')</h1>
            <div class="topbar-right">
                @if(auth()->check())
                <span class="text-muted">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                    @if(auth()->user()->role)
                    <br><small class="badge bg-primary">{{ auth()->user()->role->nombre }}</small>
                    @endif
                </span>
                @endif
            </div>
        </div>
        
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        @yield('content')
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
