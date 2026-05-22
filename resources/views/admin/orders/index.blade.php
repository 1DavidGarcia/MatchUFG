@extends('layouts.admin')

@section('title', 'Gestión de Pedidos')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">Pedidos</h1>
    <p class="text-slate-500 mt-1">Administra y actualiza el estado de las ventas.</p>
</div>

@if(session('success'))
    <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl mb-6 text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="stat-card p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="bg-dark-bg/50 text-slate-500 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">Cliente</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4">Fecha</th>
                    <th class="px-6 py-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-dark-border">
                @foreach($orders as $order)
                <tr>
                    <td class="px-6 py-4 font-mono text-indigo-400">#{{ $order->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-white">{{ $order->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $order->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 text-white font-bold">
                        ${{ number_format($order->total_amount, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $colors = [
                                'pending' => 'bg-slate-500/20 text-slate-400',
                                'processing' => 'bg-indigo-500/20 text-indigo-400',
                                'shipped' => 'bg-amber-500/20 text-amber-400',
                                'delivered' => 'bg-emerald-500/20 text-emerald-400',
                                'cancelled' => 'bg-red-500/20 text-red-400',
                            ];
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $colors[$order->status] }}">
                            {{ strtoupper($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-500">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="bg-dark-bg border border-dark-border rounded px-2 py-1 text-xs focus:ring-1 focus:ring-indigo-500 outline-none">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Procesando</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Enviado</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Entregado</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                            <button type="submit" class="p-1 bg-indigo-500/10 text-indigo-400 rounded hover:bg-indigo-500/20 transition-colors">
                                💾
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $orders->links() }}
</div>
@endsection
