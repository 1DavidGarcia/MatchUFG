<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin · @yield('title', 'Dashboard') — Match</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: { bg: '#121212', card: '#1e1e1e', sidebar: '#161616', border: '#2a2a2a' }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #121212; color: #f1f5f9; }
        .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: 256px; background: #161616; border-right: 1px solid #2a2a2a; z-index: 40; overflow-y: auto; }
        .main-content { margin-left: 256px; min-height: 100vh; padding: 2rem; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 20px; border-radius: 8px; margin: 2px 12px; font-size: 14px; font-weight: 500; color: #94a3b8; transition: all .15s; text-decoration: none; }
        .nav-item:hover { background: #1e1e1e; color: #f1f5f9; }
        .nav-item.active { background: rgba(99,102,241,.15); color: #818cf8; }
        .stat-card { background: #1e1e1e; border: 1px solid #2a2a2a; border-radius: 12px; padding: 1.25rem; transition: border-color .2s; }
        .stat-card:hover { border-color: #6366f1; }
        .table-row:hover { background: rgba(99,102,241,.04); }
    </style>
    @stack('styles')
</head>
<body>

{{-- ─── SIDEBAR ────────────────────────────────────────────────────────────────── --}}
<aside class="sidebar flex flex-col">
    {{-- Logo --}}
    <div class="p-6 border-b border-dark-border">
        <h1 class="text-xl font-bold">
            <span style="background: linear-gradient(135deg, #6366f1, #34d399); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Match Admin</span>
        </h1>
        <p class="text-xs text-slate-500 mt-1">Panel de Control</p>
    </div>

    {{-- Usuario actual --}}
    @auth
    <div class="px-6 py-4 border-b border-dark-border">
        <p class="text-xs text-slate-500">Sesión activa</p>
        <p class="text-sm font-medium text-slate-200 mt-1 truncate">{{ Auth::user()->name }}</p>
        <span class="text-xs bg-indigo-500/10 text-indigo-400 px-2 py-0.5 rounded mt-1 inline-block">Admin</span>
    </div>
    @endauth

    {{-- Navegación --}}
    <nav class="flex-1 py-4">
        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider px-6 mb-2">General</p>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span>📊</span> Dashboard
        </a>

        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider px-6 mb-2 mt-4">Catálogo</p>
        <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <span>📁</span> Categorías
        </a>
        <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <span>📦</span> Productos
        </a>
        <a href="{{ route('admin.banners.index') }}" class="nav-item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
            <span>🖼️</span> Banners
        </a>

        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider px-6 mb-2 mt-4">Usuarios</p>
        <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span>👥</span> Usuarios
        </a>

        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider px-6 mb-2 mt-4">Tienda & Control</p>
        <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span>💰</span> Pedidos
        </a>
        <a href="{{ route('admin.audit.index') }}" class="nav-item {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
            <span>🛡️</span> Auditoría Global
        </a>
        
        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider px-6 mb-2 mt-4">Monitoreo</p>
        <a href="/pulse" class="nav-item" target="_blank">
            <span>⚡</span> Pulse (Rendimiento)
        </a>
        <a href="/telescope" class="nav-item" target="_blank">
            <span>🔭</span> Telescope (Debug)
        </a>

        <a href="{{ route('products.index') }}" class="nav-item" target="_blank">
            <span>🛍️</span> Ver Tienda ↗
        </a>


    </nav>

    {{-- Cerrar sesión --}}
    <div class="p-4 border-t border-dark-border">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full text-left text-sm text-slate-500 hover:text-red-400 transition-colors px-4 py-2 rounded-lg flex items-center gap-2">
                <span>🚪</span> Cerrar Sesión
            </button>
        </form>
    </div>
</aside>

{{-- ─── CONTENIDO PRINCIPAL ─────────────────────────────────────────────────────── --}}
<div class="main-content">

    {{-- Mensajes Flash --}}
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl text-sm mb-6">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl text-sm mb-6">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

<script src="{{ asset('js/defer-loader.js') }}"></script>
@stack('scripts')
</body>
</html>
