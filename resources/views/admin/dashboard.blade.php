@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">Dashboard</h1>
    <p class="text-slate-500 mt-1">Resumen general de tu tienda — {{ now()->format('d/m/Y') }}</p>
</div>

{{-- ─── TARJETAS DE ESTADÍSTICAS ──────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">

    {{-- Total Inventario (NUEVO) --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Inventario</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ number_format($stats['total_stock']) }}</h3>
                <p class="text-xs text-slate-500 mt-1">Unidades totales en stock</p>
            </div>
            <div class="w-12 h-12 bg-indigo-500/10 rounded-xl flex items-center justify-center text-2xl">🏬</div>
        </div>
    </div>

    {{-- Productos Agotados (Refactorizado) --}}
    <div class="stat-card {{ $stats['out_of_stock'] > 0 ? 'border-red-500/50 bg-red-500/5' : 'border-emerald-500/30 bg-emerald-500/5' }}">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider {{ $stats['out_of_stock'] > 0 ? 'text-red-400' : 'text-emerald-400' }}">
                    Estado de Inventario
                </p>
                <h3 class="text-3xl font-bold {{ $stats['out_of_stock'] > 0 ? 'text-red-400' : 'text-emerald-400' }} mt-2">
                    {{ $stats['out_of_stock'] }}
                </h3>
            </div>
            <div class="w-12 h-12 {{ $stats['out_of_stock'] > 0 ? 'bg-red-500/20' : 'bg-emerald-500/20' }} rounded-xl flex items-center justify-center text-2xl">
                {{ $stats['out_of_stock'] > 0 ? '⚠️' : '✅' }}
            </div>
        </div>
        @if($stats['out_of_stock'] > 0)
            <p class="text-xs text-red-400 mt-3 font-semibold">⚠️ {{ $stats['out_of_stock'] }} Productos Agotados</p>
        @else
            <p class="text-xs text-emerald-400 mt-3 font-semibold">✅ Ningún producto agotado</p>
        @endif
    </div>


    {{-- Usuarios Registrados --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Usuarios</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $stats['total_users'] }}</h3>
                <p class="text-xs text-emerald-400 mt-1">+{{ $stats['new_users_30d'] }} últimos 30 días</p>
            </div>
            <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center text-2xl">👥</div>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 mt-3 inline-block">Ver todos →</a>
    </div>

    {{-- Categorías --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Categorías</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $stats['total_categories'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-indigo-500/10 rounded-xl flex items-center justify-center text-2xl">📁</div>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 mt-3 inline-block">Gestionar →</a>
    </div>

    {{-- Ventas Reales --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ventas Totales</p>
                <h3 class="text-3xl font-bold text-white mt-2">${{ number_format($stats['total_sales'], 2) }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center text-2xl">💰</div>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 mt-3 inline-block">Ver pedidos →</a>
    </div>


</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- ─── PRODUCTOS CON STOCK BAJO ─────────────────────────────────────────── --}}
    <div class="stat-card">
        <h2 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <span>⚠️</span> Stock Bajo (≤ 5 unidades)
        </h2>
        @if($lowStockProducts->isEmpty())
            <p class="text-slate-500 text-sm">No hay productos con stock bajo. ✅</p>
        @else
            <div class="space-y-3">
                @foreach($lowStockProducts as $product)
                <div class="flex items-center justify-between py-2 border-b border-dark-border last:border-0">
                    <div>
                        <p class="text-sm font-medium text-white">{{ $product->name }}</p>
                        <p class="text-xs text-slate-500">{{ $product->category?->name }} · SKU: {{ $product->sku }}</p>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded {{ $product->stock === 0 ? 'bg-red-500/20 text-red-400' : 'bg-amber-500/20 text-amber-400' }}">
                        {{ $product->stock }} uds.
                    </span>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ─── LOG DE ACTIVIDAD RECIENTE ───────────────────────────────────────── --}}
    <div class="stat-card">
        <h2 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <span>📋</span> Actividad Reciente
        </h2>
        @if($recentLogs->isEmpty())
            <p class="text-slate-500 text-sm">Sin actividad registrada aún.</p>
        @else
            <div class="space-y-3">
                @foreach($recentLogs as $log)
                <div class="flex items-start gap-3 py-2 border-b border-dark-border last:border-0">
                    <div class="w-7 h-7 rounded-full bg-indigo-500/10 flex items-center justify-center text-xs flex-shrink-0">
                        {{ substr($log->user->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-slate-300 truncate">{{ $log->description }}</p>
                        <p class="text-xs text-slate-600 mt-0.5">
                            {{ $log->user->name ?? 'Admin' }} · {{ $log->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <span class="text-xs text-slate-600 flex-shrink-0">{{ $log->ip_address }}</span>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
