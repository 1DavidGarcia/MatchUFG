@extends('layouts.app')

@section('title', 'Historial de Notificaciones')

@section('content')
<div style="max-width:800px; margin:0 auto; padding:2.5rem 1.5rem;">

    <div style="margin-bottom:2.5rem; display:flex; justify-content:space-between; align-items:flex-end;">
        <div>
            <h1 style="font-size:2rem; font-weight:700; color:#f1f5f9;">Notificaciones</h1>
            <p style="color:#64748b; margin-top:.35rem;">Historial de tus pruebas virtuales y actualizaciones.</p>
        </div>
        @if(!$notifications->isEmpty())
        <button onclick="markAllReadHistory()" 
                style="background:rgba(99,102,241,.1); color:#818cf8; border:1px solid rgba(99,102,241,.2);
                       padding:.5rem 1rem; border-radius:10px; font-size:.85rem; font-weight:600; cursor:pointer;">
            Marcar todas como leídas
        </button>
        @endif
    </div>

    @if($notifications->isEmpty())
        <div style="text-align:center; padding:5rem 2rem; background:#1e1e1e; border-radius:16px; border:1px solid #2a2a2a;">
            <div style="font-size:3.5rem; margin-bottom:1rem; opacity:.2;">🔔</div>
            <h2 style="font-size:1.1rem; font-weight:600; color:#f1f5f9;">No tienes notificaciones</h2>
            <p style="color:#64748b; margin:.5rem 0;">Cuando realices una prueba virtual, aquí aparecerá el resultado.</p>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:1rem;">
            @foreach($notifications as $notif)
                @php $isOk = $notif->status === 'completed'; @endphp
                <div style="background:#1e1e1e; border:1px solid {{ $notif->notified_at ? '#2a2a2a' : 'rgba(99,102,241,.3)' }}; 
                            border-radius:16px; padding:1.25rem; display:flex; gap:1.25rem; align-items:start;
                            position:relative; transition:transform .2s;"
                     onmouseover="this.style.transform='translateX(4px)'"
                     onmouseout="this.style.transform='translateX(0)'">
                    
                    @if(!$notif->notified_at)
                        <div style="position:absolute; left:-4px; top:50%; transform:translateY(-50%); 
                                    width:8px; height:8px; background:#6366f1; border-radius:50%; 
                                    box-shadow:0 0 10px #6366f1;"></div>
                    @endif

                    <div style="width:48px; height:48px; border-radius:12px; background:{{ $isOk ? 'rgba(52,211,153,.1)' : 'rgba(239,68,68,.1)' }};
                                display:flex; align-items:center; justify-content:center; font-size:1.5rem; flex-shrink:0;">
                        {{ $isOk ? '✅' : '❌' }}
                    </div>

                    <div style="flex:1;">
                        <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:.35rem;">
                            <h3 style="font-size:.95rem; font-weight:600; color:#f1f5f9; margin:0;">
                                {{ $isOk ? '¡Prueba Completada!' : 'Error en la Prueba' }}
                            </h3>
                            <span style="font-size:.72rem; color:#475569;">{{ $notif->updated_at->diffForHumans() }}</span>
                        </div>
                        
                        <p style="font-size:.85rem; color:#94a3b8; line-height:1.5; margin:0 0 .85rem;">
                            @if($isOk)
                                Tu prueba de <strong>{{ $notif->product?->name }}</strong> ya está lista para ver.
                            @else
                                Lo sentimos, hubo un problema al procesar <strong>{{ $notif->product?->name }}</strong>. 
                                {{ $notif->error_message ? '(' . Str::limit($notif->error_message, 50) . ')' : '' }}
                            @endif
                        </p>

                        <div style="display:flex; gap:1rem; align-items:center;">
                            @if($isOk)
                                <a href="{{ route('products.show', $notif->product?->slug) }}" 
                                   style="font-size:.8rem; font-weight:700; color:#818cf8; text-decoration:none;">
                                    Ver Producto →
                                </a>
                                <a href="{{ route('account.fittings') }}#fitting-card-{{ $notif->id }}" 
                                   style="font-size:.8rem; font-weight:600; color:#475569; text-decoration:none;">
                                    Ver en Mis Pruebas
                                </a>
                            @else
                                <form action="{{ route('fitting.retry', $notif->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" style="background:none; border:none; padding:0; font-size:.8rem; 
                                                                 font-weight:700; color:#f87171; cursor:pointer;">
                                        Reintentar Prueba 🔄
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    @if($isOk && $notif->processed_image_path)
                        <div style="width:70px; height:90px; border-radius:10px; overflow:hidden; border:1px solid #2a2a2a; flex-shrink:0;">
                            <img src="{{ Storage::url($notif->processed_image_path) }}" 
                                 style="width:100%; height:100%; object-fit:cover;">
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div style="margin-top:2.5rem;">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
    async function markAllReadHistory() {
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        await fetch('{{ route("fitting.mark-read") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        });
        window.location.reload();
    }
</script>
@endpush
@endsection
