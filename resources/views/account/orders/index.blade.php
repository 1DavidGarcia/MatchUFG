@extends('layouts.app')

@section('title', 'Mis Pedidos')

@section('content')
<div style="max-width:900px; margin:0 auto; padding:3rem 1.5rem;">

    <div style="margin-bottom:2.5rem;">
        <h1 style="font-size:2.25rem; font-weight:800; color:#f1f5f9; letter-spacing:-0.025em;">Mis Pedidos</h1>
        <p style="color:#64748b; margin-top:0.5rem;">Gestiona y rastrea el estado de tus compras.</p>
    </div>

    @if($orders->isEmpty())
        <div style="text-align:center; padding:5rem 2rem; background:#1e1e1e; border-radius:24px; border:1px solid #2a2a2a;">
            <div style="font-size:4rem; margin-bottom:1.5rem;">📦</div>
            <h2 style="font-size:1.25rem; font-weight:700; color:#f1f5f9;">Aún no tienes pedidos</h2>
            <p style="color:#64748b; margin:0.5rem 0 2rem;">¿Qué tal si empiezas por explorar nuestro catálogo?</p>
            <a href="{{ route('products.index') }}" 
               style="display:inline-block; background:#6366f1; color:#fff; padding:0.8rem 2rem; 
                      border-radius:14px; font-weight:700; text-decoration:none;">
                Ir a la Tienda
            </a>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:1.5rem;">
            @foreach($orders as $order)
            <div style="background:#1e1e1e; border:1px solid #2a2a2a; border-radius:20px; overflow:hidden;">
                {{-- Header del pedido --}}
                <div style="padding:1.25rem 1.5rem; background:#252525; border-bottom:1px solid #2a2a2a; 
                            display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <span style="font-size:0.75rem; text-transform:uppercase; color:#64748b; font-weight:700; letter-spacing:0.05em;">Orden</span>
                        <h3 style="font-size:1.1rem; color:#f1f5f9; font-weight:700; margin:0;">#{{ $order->id }}</h3>
                    </div>
                    <div style="text-align:right;">
                        <span style="font-size:0.75rem; text-transform:uppercase; color:#64748b; font-weight:700; letter-spacing:0.05em;">Estado</span>
                        @php
                            $colors = [
                                'pending' => '#94a3b8',
                                'processing' => '#818cf8',
                                'shipped' => '#fbbf24',
                                'delivered' => '#34d399',
                                'cancelled' => '#f87171',
                            ];
                        @endphp
                        <div style="color:{{ $colors[$order->status] }}; font-weight:800; font-size:0.9rem;">
                            {{ strtoupper($order->status) }}
                        </div>
                    </div>
                </div>

                {{-- Items --}}
                <div style="padding:1.5rem;">
                    @foreach($order->items as $item)
                    <div style="display:flex; gap:1.25rem; align-items:center; padding-bottom:1rem; 
                                margin-bottom:1rem; border-bottom:1px solid #2a2a2a;">
                        <div style="width:60px; height:60px; border-radius:12px; background:#161616; overflow:hidden;">
                            @if($item->product->main_image_path)
                                <img src="{{ Storage::url($item->product->main_image_path) }}" 
                                     style="width:100%; height:100%; object-fit:cover;">
                            @endif
                        </div>
                        <div style="flex:1;">
                            <h4 style="color:#f1f5f9; font-size:0.95rem; font-weight:600; margin:0;">{{ $item->product->name }}</h4>
                            <p style="color:#64748b; font-size:0.8rem; margin:0.25rem 0 0;">
                                Cantidad: {{ $item->quantity }} · ${{ number_format($item->price, 2) }} c/u
                            </p>
                        </div>
                        <div style="font-weight:700; color:#f1f5f9;">
                            ${{ number_format($item->price * $item->quantity, 2) }}
                        </div>
                    </div>
                    @endforeach

                    {{-- Footer con total --}}
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.5rem;">
                        <div style="font-size:0.85rem; color:#64748b;">
                            {{ $order->created_at->format('d M, Y') }}
                        </div>
                        <div style="font-size:1.1rem; color:#f1f5f9; font-weight:800;">
                            <span style="font-weight:400; font-size:0.85rem; color:#64748b; margin-right:0.5rem;">Total:</span>
                            ${{ number_format($order->total_amount, 2) }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top:2.5rem;">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
