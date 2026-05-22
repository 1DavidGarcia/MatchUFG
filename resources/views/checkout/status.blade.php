@extends('layouts.app')

@section('title', $success ? '¡Pago Exitoso!' : 'Error en el Pago')

@section('content')
<div style="max-width:600px; margin:4rem auto; padding:2rem; text-align:center;">
    
    <div style="background:#1e1e1e; border:1px solid #2a2a2a; border-radius:24px; padding:3rem 2rem; box-shadow:0 20px 50px rgba(0,0,0,0.3);">
        
        <div style="width:80px; height:80px; border-radius:50%; margin:0 auto 2rem; 
                    display:flex; align-items:center; justify-content:center; font-size:2.5rem;
                    background:{{ $success ? 'rgba(52,211,153,0.1)' : 'rgba(239,68,68,0.1)' }};
                    color:{{ $success ? '#34d399' : '#f87171' }};
                    border:2px solid {{ $success ? 'rgba(52,211,153,0.2)' : 'rgba(239,68,68,0.2)' }};">
            {{ $success ? '✅' : '❌' }}
        </div>

        <h1 style="font-size:1.75rem; font-weight:800; color:#f1f5f9; margin-bottom:1rem;">
            {{ $success ? '¡Gracias por tu compra!' : 'Ocurrió un problema' }}
        </h1>

        <p style="color:#94a3b8; line-height:1.6; margin-bottom:2rem;">
            {{ $message }}
        </p>

        @if($transactionId)
            <div style="background:#161616; border-radius:12px; padding:1rem; margin-bottom:2.5rem; border:1px solid #262626;">
                <p style="font-size:0.7rem; color:#475569; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.25rem;">ID de Transacción</p>
                <p style="font-family:monospace; color:#818cf8; font-size:0.9rem;">{{ $transactionId }}</p>
            </div>
        @endif

        <div style="display:flex; flex-direction:column; gap:1rem;">
            <a href="{{ route('home') }}" 
               style="background:#6366f1; color:#fff; padding:1rem; border-radius:12px; font-weight:700; text-decoration:none; transition:opacity 0.2s;"
               onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                Volver a la tienda
            </a>
            
            @if(!$success)
                <a href="{{ route('cart.index') }}" 
                   style="background:transparent; color:#94a3b8; padding:1rem; border-radius:12px; font-weight:600; text-decoration:none; border:1px solid #2a2a2a; transition:all 0.2s;"
                   onmouseover="this.style.color='#f1f5f9'; this.style.borderColor='#404040'" onmouseout="this.style.color='#94a3b8'; this.style.borderColor='#2a2a2a'">
                    Reintentar desde el carrito
                </a>
            @endif
        </div>
    </div>

    <p style="margin-top:2.5rem; color:#475569; font-size:0.8rem;">
        Si tienes dudas sobre tu pedido, contáctanos a <a href="mailto:soporte@match.com" style="color:#6366f1;">soporte@match.com</a>
    </p>
</div>
@endsection
