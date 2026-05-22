@extends('layouts.app')

@section('title', 'Mis Pruebas Virtuales')

@section('content')
<div style="max-width:1280px; margin:0 auto; padding:2.5rem 1.5rem;">

    <div style="margin-bottom:2.5rem;">
        <h1 style="font-size:2rem; font-weight:700; color:#f1f5f9;">Mis Pruebas Virtuales</h1>
        <p style="color:#64748b; margin-top:.35rem;">Aquí puedes revisar todas las fotos que procesamos con IA para ti.</p>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div style="background:rgba(52,211,153,.1); border:1px solid rgba(52,211,153,.25); border-radius:12px;
                padding:.9rem 1.2rem; color:#34d399; font-size:.875rem; margin-bottom:1.5rem;">
        ✅ {{ session('success') }}
    </div>
    @endif
    @if(session('cart_added'))
    <div style="background:rgba(99,102,241,.1); border:1px solid rgba(99,102,241,.25); border-radius:12px;
                padding:.9rem 1.2rem; color:#818cf8; font-size:.875rem; margin-bottom:1.5rem;">
        🛒 {{ session('cart_added') }}
    </div>
    @endif

    @if($fittings->isEmpty())
        <div style="text-align:center; padding:5rem 2rem; background:#1e1e1e; border-radius:16px; border:1px solid #2a2a2a;">
            <div style="font-size:4rem; margin-bottom:1rem;">👗</div>
            <h2 style="font-size:1.25rem; font-weight:600; color:#f1f5f9;">Aún no has hecho ninguna prueba</h2>
            <p style="color:#64748b; margin:.5rem 0 1.5rem;">Explora el catálogo y pruébate la ropa virtualmente con IA.</p>
            <a href="{{ route('products.index') }}"
               style="background:#6366f1; color:#fff; padding:.7rem 1.75rem; border-radius:12px;
                      font-weight:600; text-decoration:none; font-size:.9rem;">
                Ir al Catálogo
            </a>
        </div>
    @else

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px,1fr)); gap:1.25rem;">
            @foreach($fittings as $fitting)
            <div id="fitting-card-{{ $fitting->id }}"
                 style="background:#1e1e1e; border:1px solid #2a2a2a; border-radius:14px;
                        overflow:hidden; transition:transform .2s, box-shadow .2s; display:flex; flex-direction:column;"
                 onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 20px 40px rgba(99,102,241,.15)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">

                {{-- ── Miniatura (sin recorte: contain) ─────────────────────── --}}
                <div style="aspect-ratio:1/1; background:#111; display:flex; align-items:center;
                            justify-content:center; position:relative; overflow:hidden;">
                    @if($fitting->processed_image_path)
                        {{-- Imagen generada por IA — sin recorte --}}
                        <img src="{{ Storage::url($fitting->processed_image_path) }}"
                             alt="Resultado IA"
                             style="max-width:100%; max-height:100%; object-fit:contain; display:block;">
                    @elseif($fitting->original_image_path)
                        {{-- Foto original mientras procesa --}}
                        <img src="{{ Storage::url($fitting->original_image_path) }}"
                             alt="Foto original"
                             style="max-width:100%; max-height:100%; object-fit:contain; display:block; opacity:.45;">
                        @if(in_array($fitting->status, ['processing', 'pending']))
                        <div style="position:absolute; inset:0; display:flex; flex-direction:column;
                                    align-items:center; justify-content:center; gap:.5rem;
                                    background:rgba(0,0,0,.35);">
                            <div style="width:34px; height:34px; border:3px solid rgba(99,102,241,.3);
                                        border-top-color:#6366f1; border-radius:50%;
                                        animation:spin .75s linear infinite;"></div>
                            <span style="font-size:.75rem; color:#94a3b8;">
                                {{ $fitting->status === 'processing' ? 'Procesando...' : 'En cola...' }}
                            </span>
                        </div>
                        @endif
                    @else
                        <span style="font-size:3rem; opacity:.1;">👗</span>
                    @endif

                    {{-- Badge de estado --}}
                    <div style="position:absolute; top:8px; right:8px;">
                        @php
                            $bs = match($fitting->status) {
                                'completed'  => 'background:rgba(52,211,153,.2); color:#34d399; border:1px solid rgba(52,211,153,.3);',
                                'processing' => 'background:rgba(251,191,36,.2); color:#fbbf24; border:1px solid rgba(251,191,36,.3);',
                                'failed'     => 'background:rgba(239,68,68,.2); color:#f87171; border:1px solid rgba(239,68,68,.3);',
                                default      => 'background:rgba(148,163,184,.15); color:#94a3b8; border:1px solid rgba(148,163,184,.2);',
                            };
                            $bt = match($fitting->status) {
                                'completed'  => '✅ Completado',
                                'processing' => '⏳ Procesando',
                                'failed'     => '❌ Fallido',
                                default      => '🕐 Pendiente',
                            };
                        @endphp
                        <span style="font-size:.68rem; font-weight:700; padding:3px 8px; border-radius:20px; {{ $bs }}">
                            {{ $bt }}
                        </span>
                    </div>
                </div>

                {{-- ── Info del producto ─────────────────────────────────────── --}}
                <div style="padding:1rem; flex:1; display:flex; flex-direction:column; gap:.5rem;">
                    <h3 style="font-weight:600; color:#f1f5f9; font-size:.9rem;
                               white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;">
                        {{ $fitting->product?->name ?? 'Producto eliminado' }}
                    </h3>
                    <p style="font-size:.72rem; color:#475569; margin:0;">
                        {{ $fitting->created_at->format('d/m/Y · H:i') }}
                    </p>

                    @if($fitting->status === 'failed' && $fitting->error_message)
                        <p style="font-size:.72rem; color:#f87171; margin:0; line-height:1.4;">
                            {{ Str::limit($fitting->error_message, 70) }}
                        </p>
                    @endif

                    <div style="margin-top:auto; padding-top:.5rem; display:flex; flex-direction:column; gap:.5rem;">

                        {{-- Botón: Ver resultado en MODAL --}}
                        @if($fitting->status === 'completed' && $fitting->processed_image_path)
                            <button onclick="openModal(
                                        '{{ Storage::url($fitting->processed_image_path) }}',
                                        '{{ e($fitting->product?->name ?? 'Resultado') }}',
                                        {{ $fitting->product_id }},
                                        '{{ e($fitting->product?->slug ?? '') }}',
                                        {{ $fitting->product?->price ?? 0 }}
                                    )"
                                    style="width:100%; padding:.55rem; font-size:.8rem; font-weight:600;
                                           background:rgba(99,102,241,.12); color:#818cf8;
                                           border:1px solid rgba(99,102,241,.3); border-radius:9px;
                                           cursor:pointer; font-family:inherit; transition:all .2s;"
                                    onmouseover="this.style.background='rgba(99,102,241,.22)'"
                                    onmouseout="this.style.background='rgba(99,102,241,.12)'">
                                🔍 Ver resultado completo
                            </button>
                        @endif

                        {{-- Botón: Reintentar (failed / pending atascado) --}}
                        @if(in_array($fitting->status, ['failed', 'pending']))
                            <form action="{{ route('fitting.retry', $fitting->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        style="width:100%; padding:.55rem; font-size:.8rem; font-weight:600;
                                               background:rgba(239,68,68,.1); color:#f87171;
                                               border:1px solid rgba(239,68,68,.25); border-radius:9px;
                                               cursor:pointer; font-family:inherit; transition:all .2s;"
                                        onmouseover="this.style.background='rgba(239,68,68,.2)'"
                                        onmouseout="this.style.background='rgba(239,68,68,.1)'">
                                    🔄 Reintentar prueba
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Paginación --}}
        @if($fittings->hasPages())
            <div style="display:flex; justify-content:center; gap:.5rem; flex-wrap:wrap; margin-top:2.5rem;">
                @if(!$fittings->onFirstPage())
                    <a href="{{ $fittings->previousPageUrl() }}"
                       style="padding:.5rem .9rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:10px; font-size:.875rem; text-decoration:none;">‹</a>
                @endif
                @foreach($fittings->getUrlRange(1, $fittings->lastPage()) as $page => $url)
                    @if($page == $fittings->currentPage())
                        <span style="padding:.5rem .9rem; background:#6366f1; color:#fff; border-radius:10px; font-size:.875rem; font-weight:600;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:.5rem .9rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:10px; font-size:.875rem; text-decoration:none;">{{ $page }}</a>
                    @endif
                @endforeach
                @if($fittings->hasMorePages())
                    <a href="{{ $fittings->nextPageUrl() }}"
                       style="padding:.5rem .9rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:10px; font-size:.875rem; text-decoration:none;">›</a>
                @endif
            </div>
        @endif
    @endif
</div>

{{-- ════════════════════════════════════════════════════════════════════════
     MODAL — Ver resultado completo + Añadir al carrito
     ════════════════════════════════════════════════════════════════════════ --}}
<div id="fitting-modal"
     onclick="if(event.target===this) closeModal()"
     style="display:none; position:fixed; inset:0; z-index:1000;
            background:rgba(0,0,0,.8); backdrop-filter:blur(10px);
            align-items:center; justify-content:center; padding:1.5rem;">

    <div style="background:#1a1a1a; border:1px solid #2a2a2a; border-radius:20px;
                max-width:900px; width:100%; max-height:92vh;
                display:flex; flex-direction:column; overflow:hidden;
                box-shadow:0 40px 100px rgba(0,0,0,.7);
                animation:modalIn .3s ease;">

        {{-- Header del modal --}}
        <div style="padding:1.2rem 1.5rem; border-bottom:1px solid #2a2a2a;
                    display:flex; justify-content:space-between; align-items:center; flex-shrink:0;">
            <div>
                <p style="font-size:.72rem; color:#818cf8; font-weight:600;
                          text-transform:uppercase; letter-spacing:.08em; margin:0;">
                    Resultado del Probador Virtual IA
                </p>
                <h2 id="modal-product-name"
                    style="font-size:1.1rem; font-weight:700; color:#f1f5f9; margin:.2rem 0 0;"></h2>
            </div>
            <button onclick="closeModal()"
                    style="width:36px; height:36px; background:rgba(255,255,255,.06);
                           border:1px solid #2a2a2a; border-radius:9px; cursor:pointer;
                           color:#64748b; font-size:1.1rem; display:flex;
                           align-items:center; justify-content:center; transition:all .2s;"
                    onmouseover="this.style.background='rgba(239,68,68,.15)'; this.style.color='#f87171';"
                    onmouseout="this.style.background='rgba(255,255,255,.06)'; this.style.color='#64748b';">
                ✕
            </button>
        </div>

        {{-- Cuerpo: imagen + acciones --}}
        <div style="display:grid; grid-template-columns:1fr 300px; flex:1; overflow:hidden; min-height:0;">

            {{-- Imagen completa SIN recorte --}}
            <div style="background:#0d0d0d; display:flex; align-items:center;
                        justify-content:center; overflow:auto; padding:1.5rem;">
                <img id="modal-image"
                     src=""
                     alt="Resultado IA"
                     style="max-width:100%; max-height:70vh; object-fit:contain;
                            border-radius:12px; box-shadow:0 20px 60px rgba(0,0,0,.5);">
            </div>

            {{-- Panel lateral: info + acciones --}}
            <div style="border-left:1px solid #2a2a2a; padding:1.5rem;
                        display:flex; flex-direction:column; gap:1.25rem; overflow-y:auto;">

                {{-- Descripción del resultado --}}
                <div style="background:rgba(99,102,241,.07); border:1px solid rgba(99,102,241,.2);
                            border-radius:12px; padding:1rem;">
                    <p style="font-size:.78rem; color:#818cf8; font-weight:600; margin:0 0 .4rem;">
                        ✨ Generado por IA
                    </p>
                    <p style="font-size:.8rem; color:#94a3b8; line-height:1.55; margin:0;">
                        Esta imagen muestra cómo te quedaría la prenda. ¿Te gusta cómo luce?
                    </p>
                </div>

                {{-- Precio --}}
                <div>
                    <p style="font-size:.72rem; color:#64748b; margin:0 0 .25rem; text-transform:uppercase; letter-spacing:.06em;">Precio</p>
                    <p id="modal-price"
                       style="font-size:1.75rem; font-weight:800; color:#f1f5f9; margin:0;"></p>
                </div>

                {{-- Botón: Añadir al carrito --}}
                <form id="modal-cart-form" action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" id="modal-product-id" name="product_id" value="">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit"
                            style="width:100%; padding:1rem;
                                   background:linear-gradient(135deg, #6366f1, #34d399);
                                   border:none; border-radius:12px; color:#fff;
                                   font-size:.95rem; font-weight:700; font-family:inherit;
                                   cursor:pointer; transition:opacity .2s, transform .15s;
                                   display:flex; align-items:center; justify-content:center; gap:.5rem;"
                            onmouseover="this.style.opacity='.88'; this.style.transform='translateY(-1px)';"
                            onmouseout="this.style.opacity='1'; this.style.transform='';">
                        🛒 Añadir al carrito
                    </button>
                </form>

                {{-- Botón: Ver producto --}}
                <a id="modal-product-link" href="#"
                   style="display:block; text-align:center; font-size:.82rem; font-weight:600;
                          color:#64748b; text-decoration:none; border:1px solid #2a2a2a;
                          border-radius:10px; padding:.65rem; transition:all .2s;"
                   onmouseover="this.style.color='#f1f5f9'; this.style.borderColor='#3a3a3a';"
                   onmouseout="this.style.color='#64748b'; this.style.borderColor='#2a2a2a';">
                    Ver página del producto →
                </a>

                {{-- Descargar resultado --}}
                <a id="modal-download-link" href="#" download="mi-prueba-virtual.png"
                   style="display:block; text-align:center; font-size:.78rem; color:#475569;
                          text-decoration:none; transition:color .2s;"
                   onmouseover="this.style.color='#94a3b8'"
                   onmouseout="this.style.color='#475569'">
                    ⬇️ Descargar imagen
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin    { to { transform: rotate(360deg); } }
    @keyframes modalIn { from { opacity:0; transform:scale(.96) translateY(12px); } to { opacity:1; transform:scale(1) translateY(0); } }
</style>

@push('scripts')
<script>
    const modal = document.getElementById('fitting-modal');

    // Datos del producto activo en el modal
    let activeProductId   = null;
    let activeProductSlug = null;

    function openModal(imageUrl, productName, productId, productSlugOrName, price) {
        document.getElementById('modal-image').src          = imageUrl;
        document.getElementById('modal-product-name').textContent = productName;
        document.getElementById('modal-price').textContent  = '$' + parseFloat(price).toFixed(2);
        document.getElementById('modal-product-id').value  = productId;
        document.getElementById('modal-download-link').href = imageUrl;

        // Enlace al producto
        document.getElementById('modal-product-link').href =
            '/productos/' + (productSlugOrName || productId);

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        // Limpiar imagen para evitar flash al reabrir
        setTimeout(() => document.getElementById('modal-image').src = '', 300);
    }

    // Cerrar con Escape
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeModal();
    });
</script>
@endpush
@endsection
