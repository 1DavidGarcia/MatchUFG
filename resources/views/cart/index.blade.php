@extends('layouts.app')

@section('title', 'Mi Carrito')
@section('meta_description', 'Revisa y finaliza tu compra en Match.')

@section('content')
<div style="max-width:1000px; margin:0 auto; padding:2.5rem 1.5rem;">

    <h1 style="font-size:2rem; font-weight:700; color:#f1f5f9; margin-bottom:2rem;">🛒 Mi Carrito</h1>

    @if(session('success'))
    <div style="background:rgba(52,211,153,.1); border:1px solid rgba(52,211,153,.25); border-radius:12px;
                padding:.9rem 1.2rem; color:#34d399; font-size:.875rem; margin-bottom:1.5rem;">
        {{ session('success') }}
    </div>
    @endif

    @if(empty($cart))
        <div style="text-align:center; padding:5rem 2rem; background:#1e1e1e; border-radius:16px; border:1px solid #2a2a2a;">
            <div style="font-size:4rem; margin-bottom:1rem;">🛒</div>
            <h2 style="font-size:1.2rem; font-weight:600; color:#f1f5f9;">Tu carrito está vacío</h2>
            <p style="color:#64748b; margin:.5rem 0 1.5rem;">Encuentra algo que te guste en el catálogo.</p>
            <a href="{{ route('products.index') }}"
               style="background:#6366f1; color:#fff; padding:.7rem 1.75rem;
                      border-radius:12px; font-weight:600; text-decoration:none;">
                Ver Catálogo
            </a>
        </div>
    @else
        <div style="display:grid; grid-template-columns:1fr 320px; gap:1.5rem; align-items:start;">

            {{-- Lista de productos --}}
            <div style="background:#1e1e1e; border:1px solid #2a2a2a; border-radius:16px; overflow:hidden;">
                @foreach($cart as $item)
                <div style="display:flex; gap:1rem; padding:1.25rem;
                            border-bottom:1px solid #2a2a2a; align-items:center;">
                    {{-- Imagen --}}
                    <div style="width:80px; height:80px; background:#161616; border-radius:10px;
                                overflow:hidden; flex-shrink:0; display:flex; align-items:center; justify-content:center;">
                        @if($item['image'])
                            <img src="{{ Storage::url($item['image']) }}"
                                 style="max-width:100%; max-height:100%; object-fit:contain;">
                        @else
                            <span style="font-size:2rem; opacity:.2;">👗</span>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div style="flex:1; min-width:0;">
                        <a href="{{ route('products.show', $item['slug']) }}"
                           style="font-weight:600; color:#f1f5f9; text-decoration:none; font-size:.9rem;
                                  display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            {{ $item['name'] }}
                        </a>
                        <p style="color:#64748b; font-size:.8rem; margin:.3rem 0 0;">
                            ${{ number_format($item['price'], 2) }} × {{ $item['quantity'] }}
                        </p>
                    </div>

                    {{-- Subtotal + Eliminar --}}
                    <div style="text-align:right; flex-shrink:0;">
                        <p style="font-weight:700; color:#f1f5f9; font-size:.95rem; margin:0 0 .5rem;">
                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                        </p>
                        <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    style="font-size:.75rem; color:#f87171; background:none;
                                           border:none; cursor:pointer; padding:0;">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach

                {{-- Vaciar carrito --}}
                <div style="padding:1rem 1.25rem; text-align:right;">
                    <form action="{{ route('cart.clear') }}" method="POST"
                          onsubmit="return confirm('¿Vaciar todo el carrito?')">
                        @csrf
                        <button type="submit"
                                style="font-size:.8rem; color:#475569; background:none; border:none; cursor:pointer;">
                            Vaciar carrito
                        </button>
                    </form>
                </div>
            </div>

            {{-- Resumen de compra --}}
            <div style="background:#1e1e1e; border:1px solid #2a2a2a; border-radius:16px; padding:1.5rem; position:sticky; top:90px;">
                <h2 style="font-size:1rem; font-weight:700; color:#f1f5f9; margin:0 0 1.25rem;">Resumen</h2>

                <div style="display:flex; justify-content:space-between; font-size:.875rem;
                            color:#94a3b8; margin-bottom:.75rem;">
                    <span>Subtotal ({{ array_sum(array_column($cart, 'quantity')) }} artículos)</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:.875rem;
                            color:#94a3b8; margin-bottom:1.25rem; padding-bottom:1.25rem;
                            border-bottom:1px solid #2a2a2a;">
                    <span>Envío</span>
                    <span style="color:#34d399;">Gratis</span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:1.1rem;
                            font-weight:700; color:#f1f5f9; margin-bottom:1.5rem;">
                    <span>Total</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>

                <form action="{{ route('checkout.initiate') }}" method="POST">
                    @csrf
                    <button type="submit"
                            style="width:100%; padding:1rem;
                                   background:linear-gradient(135deg,#6366f1,#34d399);
                                   border:none; border-radius:12px; color:#fff;
                                   font-size:.95rem; font-weight:700; cursor:pointer;
                                   font-family:inherit; transition:transform .15s, opacity .2s;"
                            onmouseover="this.style.opacity='.9'; this.style.transform='scale(.98)';"
                            onmouseout="this.style.opacity='1'; this.style.transform='scale(1)';"
                            class="active:scale-95">
                        Proceder al pago 💳
                    </button>
                </form>
                <p style="text-align:center; font-size:.72rem; color:#475569; margin:.75rem 0 0;">
                    Pagos seguros vía <strong>Wompi El Salvador</strong>
                </p>

            </div>
        </div>
    @endif
</div>
@endsection
