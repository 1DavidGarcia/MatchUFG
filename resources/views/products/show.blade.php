@extends('layouts.app')

@section('title', e($product->name))
@section('meta_description', Str::limit(strip_tags($product->description ?? ''), 160))

@section('content')
<div style="max-width:1280px; margin:0 auto; padding:2.5rem 1.5rem;">

    {{-- ─── Breadcrumb ──────────────────────────────────────────────────────── --}}
    <nav style="font-size:.8rem; color:#64748b; margin-bottom:2rem; display:flex; align-items:center; gap:.5rem;">
        <a href="{{ route('products.index') }}" style="color:#818cf8; text-decoration:none;">Catálogo</a>
        <span>›</span>
        <span style="color:#94a3b8;">{{ $product->category?->name ?? 'Producto' }}</span>
        <span>›</span>
        <span style="color:#f1f5f9;">{{ Str::limit($product->name, 40) }}</span>
    </nav>

    {{-- ─── Layout de Producto ──────────────────────────────────────────────── --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:3rem; align-items:start;">

        {{-- ═══ LADO IZQUIERDO: Galería de imagen Avanzada ════════════════════════ --}}
        <div style="display:flex; gap:1.5rem; align-items:start;">
            
            {{-- Miniaturas (Thumbnails) - A la izquierda --}}
            <div style="display:flex; flex-direction:column; gap:1rem; width:80px; flex-shrink:0;">
                {{-- Imagen principal como miniatura --}}
                <div class="thumb-item active" 
                     onclick="switchMainImage('{{ Storage::url($product->main_image_path) }}', this)"
                     style="aspect-ratio:3/4; border-radius:10px; overflow:hidden; border:2px solid #818cf8; cursor:pointer; background:#1e1e1e;">
                    <img src="{{ Storage::url($product->main_image_path) }}" style="width:100%; height:100%; object-fit:cover;">
                </div>
                
                {{-- Galería adicional --}}
                @foreach($product->images as $galleryImg)
                    <div class="thumb-item" 
                         onclick="switchMainImage('{{ Storage::url($galleryImg->image_path) }}', this)"
                         style="aspect-ratio:3/4; border-radius:10px; overflow:hidden; border:2px solid transparent; cursor:pointer; background:#1e1e1e; transition:all .2s;">
                        <img src="{{ Storage::url($galleryImg->image_path) }}" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                @endforeach
            </div>

            {{-- Contenedor Principal con Zoom y Flechas --}}
            <div style="flex-grow:1; position:relative;">
                <div id="main-image-container" 
                     style="aspect-ratio:3/4; background:#1e1e1e; border-radius:20px; overflow:hidden;
                            border:1px solid #2a2a2a; position:relative; cursor:zoom-in;">
                    
                    @if($product->main_image_path)
                        <img src="{{ Storage::url($product->main_image_path) }}"
                             alt="{{ e($product->name) }}"
                             style="width:100%; height:100%; object-fit:cover; transition: transform 0.1s ease-out; transform-origin: center center;"
                             id="main-product-image">
                    @else
                        <div style="width:100%; height:100%; display:flex; flex-direction:column;
                                    align-items:center; justify-content:center; gap:1rem;">
                            <span style="font-size:5rem; opacity:.15;">👗</span>
                            <p style="color:#475569; font-size:.875rem;">Sin imagen</p>
                        </div>
                    @endif

                    {{-- Flechas de Navegación --}}
                    <button onclick="prevImage()" 
                            style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); 
                                   background:rgba(0,0,0,0.4); backdrop-filter:blur(8px); border:none; 
                                   color:white; width:44px; height:44px; border-radius:50%; cursor:pointer;
                                   display:flex; align-items:center; justify-content:center; font-size:1.2rem;
                                   transition:all .2s; z-index:20;"
                            onmouseover="this.style.background='rgba(99,102,241,0.8)'"
                            onmouseout="this.style.background='rgba(0,0,0,0.4)'">
                        ❮
                    </button>
                    <button onclick="nextImage()" 
                            style="position:absolute; right:1rem; top:50%; transform:translateY(-50%); 
                                   background:rgba(0,0,0,0.4); backdrop-filter:blur(8px); border:none; 
                                   color:white; width:44px; height:44px; border-radius:50%; cursor:pointer;
                                   display:flex; align-items:center; justify-content:center; font-size:1.2rem;
                                   transition:all .2s; z-index:20;"
                            onmouseover="this.style.background='rgba(99,102,241,0.8)'"
                            onmouseout="this.style.background='rgba(0,0,0,0.4)'">
                        ❯
                    </button>

                    {{-- Badges --}}
                    @if($product->is_featured)
                    <div style="position:absolute; top:16px; left:16px;
                                background:rgba(99,102,241,.9); backdrop-filter:blur(8px);
                                color:#fff; font-size:.75rem; font-weight:700;
                                padding:5px 12px; border-radius:20px; z-index:10;">
                        ⭐ Destacado
                    </div>
                    @endif

                    @if($product->discount_percentage > 0)
                        <div style="position:absolute; top:16px; right:16px;
                                    background:rgba(239,68,68,.9); backdrop-filter:blur(8px);
                                    color:#fff; font-size:.75rem; font-weight:700;
                                    padding:5px 12px; border-radius:20px; z-index:10;">
                            -{{ $product->discount_percentage }}%
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ═══ LADO DERECHO: Info + Probador Virtual ════════════════════════ --}}
        <div style="display:flex; flex-direction:column; gap:1.75rem;">

            {{-- ─ Categoría y título ───────────────────────────────────────── --}}
            <div>
                <p style="font-size:.75rem; font-weight:700; color:#818cf8;
                           text-transform:uppercase; letter-spacing:.1em; margin-bottom:.5rem;">
                    {{ $product->category?->name ?? 'Sin categoría' }}
                </p>
                <h1 style="font-size:2rem; font-weight:700; color:#f1f5f9; line-height:1.2; margin-bottom:1rem;">
                    {{ $product->name }}
                </h1>

                {{-- Precio --}}
                <div style="display:flex; align-items:baseline; gap:.75rem; flex-wrap:wrap;">
                    @if($product->discount_percentage > 0)
                        <span style="font-size:2.5rem; font-weight:800; color:#818cf8;">
                            ${{ number_format((float)$product->final_price, 2) }}
                        </span>
                        <span style="font-size:1.2rem; color:#475569; text-decoration:line-through;">
                            ${{ number_format((float)$product->price, 2) }}
                        </span>
                    @else
                        <span style="font-size:2.25rem; font-weight:800; color:#f1f5f9;">
                            ${{ number_format((float)$product->price, 2) }}
                        </span>
                        @if($product->compare_price)
                            <span style="font-size:1.1rem; color:#475569; text-decoration:line-through;">
                                ${{ number_format((float)$product->compare_price, 2) }}
                            </span>
                        @endif
                    @endif
                </div>
            </div>

            {{-- ─ Stock ────────────────────────────────────────────────────── --}}
            <div style="display:flex; align-items:center; gap:.75rem;">
                @if($product->stock > 0)
                    <span style="width:10px; height:10px; border-radius:50%;
                                 background:#34d399; display:inline-block;
                                 box-shadow:0 0 8px rgba(52,211,153,.5);"></span>
                    <span style="font-size:.875rem; color:#34d399; font-weight:500;">
                        {{ $product->stock > 10 ? 'En stock' : "Últimas {$product->stock} unidades" }}
                    </span>
                @else
                    <span style="width:10px; height:10px; border-radius:50%;
                                 background:#f87171; display:inline-block;"></span>
                    <span style="font-size:.875rem; color:#f87171; font-weight:500;">Agotado</span>
                @endif
            </div>

            {{-- ─ Botón Añadir al Carrito (NUEVO) ────────────────────────── --}}

            <div style="display:flex; gap:1rem; align-items:center;">
                <form action="{{ route('cart.add') }}" method="POST" style="flex:1;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" 
                            @if($product->stock <= 0) disabled @endif
                            style="width:100%; padding:1rem; background:#6366f1; color:#fff; 
                                   border:none; border-radius:14px; font-weight:700; font-size:1rem; 
                                   cursor:pointer; display:flex; align-items:center; justify-content:center; gap:.75rem;
                                   transition:all .2s; {{ $product->stock <= 0 ? 'opacity:.4; cursor:not-allowed;' : '' }}"
                            onmouseover="if(!this.disabled) this.style.background='#4f46e5'"
                            onmouseout="this.style.background='#6366f1'">
                        <span>🛒</span> Añadir al Carrito
                    </button>
                </form>
            </div>


            {{-- ─ Descripción ──────────────────────────────────────────────── --}}
            @if($product->description)
            <div style="border-top:1px solid #2a2a2a; padding-top:1.5rem;">
                <h2 style="font-size:.8rem; font-weight:600; color:#64748b;
                           text-transform:uppercase; letter-spacing:.08em; margin-bottom:.75rem;">
                    Descripción
                </h2>
                <p style="color:#94a3b8; font-size:.9rem; line-height:1.75;">
                    {{ $product->description }}
                </p>
            </div>
            @endif

            {{-- ─ Detalles del producto ───────────────────────────────────── --}}
            <div style="border-top:1px solid #2a2a2a; padding-top:1.5rem;">
                <h2 style="font-size:.8rem; font-weight:600; color:#64748b;
                           text-transform:uppercase; letter-spacing:.08em; margin-bottom:.75rem;">
                    Detalles
                </h2>
                <dl style="display:grid; grid-template-columns:auto 1fr; gap:.5rem 1.5rem; font-size:.875rem;">
                    <dt style="color:#64748b;">SKU</dt>
                    <dd style="color:#94a3b8; font-family:monospace;">{{ $product->sku }}</dd>
                    @if($product->gender)
                    <dt style="color:#64748b;">Género</dt>
                    <dd style="color:#94a3b8; text-transform:capitalize;">{{ $product->gender }}</dd>
                    @endif
                </dl>
            </div>

            {{-- ════════════════════════════════════════════════════════════════
                 PROBADOR VIRTUAL — La sección estrella del E-commerce
                 ════════════════════════════════════════════════════════════════ --}}
            <div id="virtual-fitting-section"
                 style="border-radius:16px; padding:1.75rem;
                        background:linear-gradient(135deg, rgba(99,102,241,.08) 0%, rgba(52,211,153,.05) 100%);
                        border:1px solid rgba(99,102,241,.25);
                        position:relative; overflow:hidden;">

                {{-- Decoración de fondo --}}
                <div style="position:absolute; top:-40px; right:-40px; width:150px; height:150px;
                            background:radial-gradient(circle, rgba(99,102,241,.15), transparent);
                            border-radius:50%; pointer-events:none;"></div>

                {{-- Cabecera de sección --}}
                <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:1rem;">
                    <div style="width:40px; height:40px; background:rgba(99,102,241,.15);
                                border-radius:12px; display:flex; align-items:center;
                                justify-content:center; font-size:1.3rem; flex-shrink:0;">✨</div>
                    <div>
                        <h3 style="font-size:1.05rem; font-weight:700; color:#f1f5f9; margin:0;">
                            Probador Virtual impulsado por IA
                        </h3>
                        <p style="font-size:.78rem; color:#64748b; margin:.2rem 0 0;">
                            Gemini 2.5 Flash · Resultado en segundos
                        </p>
                    </div>
                </div>

                <p style="font-size:.85rem; color:#94a3b8; line-height:1.6; margin-bottom:1.5rem;">
                    Sube una foto tuya de frente, bien iluminada, y nuestra Inteligencia Artificial
                    te pondrá esta prenda en segundos.
                </p>

                @auth
                    {{-- Formulario del Probador --}}
                    <form action="{{ route('virtual-fittings.store') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          id="fitting-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- Dropzone de imagen ──────────────────────────────── --}}
                        <div id="dropzone"
                             onclick="document.getElementById('user_photo').click()"
                             ondragover="event.preventDefault(); this.style.borderColor='#6366f1'; this.style.background='rgba(99,102,241,.08)'"
                             ondragleave="this.style.borderColor='rgba(99,102,241,.25)'; this.style.background='rgba(99,102,241,.04)'"
                             ondrop="handleDrop(event)"
                             style="border:2px dashed rgba(99,102,241,.35);
                                    background:rgba(99,102,241,.04);
                                    border-radius:12px; padding:2rem 1rem;
                                    text-align:center; cursor:pointer;
                                    transition:all .2s; margin-bottom:1rem;">

                            <div id="dropzone-placeholder">
                                <div style="font-size:2.5rem; margin-bottom:.5rem;">📷</div>
                                <p style="font-size:.875rem; font-weight:600; color:#818cf8; margin-bottom:.25rem;">
                                    Haz clic o arrastra tu foto aquí
                                </p>
                                <p style="font-size:.75rem; color:#475569;">
                                    JPG, PNG o WEBP · Máx. 10 MB
                                </p>
                            </div>

                            <div id="dropzone-preview" style="display:none;">
                                <img id="preview-img"
                                     src=""
                                     alt="Vista previa"
                                     style="max-height:180px; max-width:100%;
                                            border-radius:10px; object-fit:contain;">
                                <p id="preview-name"
                                   style="font-size:.75rem; color:#64748b; margin-top:.5rem;"></p>
                                <button type="button"
                                        onclick="event.stopPropagation(); clearPhoto()"
                                        style="margin-top:.5rem; font-size:.75rem; color:#f87171;
                                               background:none; border:none; cursor:pointer;
                                               text-decoration:underline;">
                                    Cambiar foto
                                </button>
                            </div>
                        </div>

                        {{-- Input oculto real --}}
                        <input type="file"
                               id="user_photo"
                               name="user_photo"
                               accept="image/jpeg,image/png,image/webp"
                               style="display:none;"
                               onchange="previewPhoto(this)">

                        @error('user_photo')
                            <p style="color:#f87171; font-size:.8rem; margin-bottom:.75rem;">⚠ {{ $message }}</p>
                        @enderror

                        {{-- Botón de submit ─────────────────────────────────── --}}
                        <button type="submit"
                                id="btn-fitting-submit"
                                @if($product->stock === 0) disabled @endif
                                style="width:100%; padding:.9rem;
                                       background:linear-gradient(135deg, #6366f1, #34d399);
                                       border:none; border-radius:12px; color:#fff;
                                       font-size:1rem; font-weight:700;
                                       font-family:inherit; cursor:pointer;
                                       transition:opacity .2s, transform .15s;
                                       {{ $product->stock === 0 ? 'opacity:.4; cursor:not-allowed;' : '' }}"
                                onmouseover="if(!this.disabled) { this.style.opacity='.9'; this.style.transform='translateY(-1px)'; }"
                                onmouseout="this.style.opacity='1'; this.style.transform='';">
                            ✨ Probar virtualmente
                        </button>

                        @if($product->stock === 0)
                            <p style="text-align:center; font-size:.8rem; color:#f87171; margin-top:.5rem;">
                                Producto sin stock — no disponible para prueba
                            </p>
                        @endif
                    </form>

                    {{-- Flash de éxito --}}
                    @if(session('fitting_queued'))
                    <div style="margin-top:1rem; background:rgba(52,211,153,.1);
                                border:1px solid rgba(52,211,153,.3); border-radius:10px;
                                padding:.85rem 1rem; color:#34d399; font-size:.875rem;">
                        ✅ ¡Tu prueba está siendo procesada! Ve a
                        <a href="{{ route('account.fittings') }}"
                           style="color:#34d399; font-weight:600; text-decoration:underline;">
                            Mis Pruebas
                        </a>
                        para ver el resultado.
                    </div>
                    @endif

                @else
                    {{-- Usuario no autenticado --}}
                    <div style="text-align:center; padding:.5rem 0;">
                        <a href="{{ route('login') }}"
                           style="display:inline-block; padding:.85rem 2rem;
                                  background:linear-gradient(135deg, #6366f1, #34d399);
                                  color:#fff; border-radius:12px; font-weight:700;
                                  font-size:.95rem; text-decoration:none;
                                  transition:opacity .2s;"
                           onmouseover="this.style.opacity='.9'"
                           onmouseout="this.style.opacity='1'">
                            Inicia sesión para probar ✨
                        </a>
                        <p style="font-size:.78rem; color:#475569; margin-top:.75rem;">
                            Crea una cuenta gratis en segundos.
                        </p>
                    </div>
                @endauth
            </div>

        </div>
        {{-- Fin lado derecho --}}
    </div>
</div>

@push('scripts')
<script>
    // ── GESTIÓN DE GALERÍA ──────────────────────────────────────────────────
    const allImages = [
        "{{ Storage::url($product->main_image_path) }}",
        @foreach($product->images as $img) "{{ Storage::url($img->image_path) }}", @endforeach
    ];
    let currentIdx = 0;

    function switchMainImage(url, thumbElement) {
        const mainImg = document.getElementById('main-product-image');
        mainImg.src = url;
        
        // Actualizar índice actual
        currentIdx = allImages.indexOf(url);

        // Actualizar bordes de miniaturas
        document.querySelectorAll('.thumb-item').forEach(item => {
            item.style.borderColor = 'transparent';
        });
        if(thumbElement) {
            thumbElement.style.borderColor = '#818cf8';
        } else {
            // Si viene de flechas, buscar el thumbnail correspondiente
            const thumbs = document.querySelectorAll('.thumb-item');
            if(thumbs[currentIdx]) thumbs[currentIdx].style.borderColor = '#818cf8';
        }
    }

    function prevImage() {
        currentIdx = (currentIdx - 1 + allImages.length) % allImages.length;
        switchMainImage(allImages[currentIdx]);
    }

    function nextImage() {
        currentIdx = (currentIdx + 1) % allImages.length;
        switchMainImage(allImages[currentIdx]);
    }

    // ── LÓGICA DE ZOOM INTERACTIVO ──────────────────────────────────────────
    const container = document.getElementById('main-image-container');
    const img = document.getElementById('main-product-image');

    if(container && img) {
        container.addEventListener('mousemove', (e) => {
            const { left, top, width, height } = container.getBoundingClientRect();
            const x = ((e.pageX - left) / width) * 100;
            const y = ((e.pageY - top - window.scrollY) / height) * 100;

            img.style.transformOrigin = `${x}% ${y}%`;
            img.style.transform = "scale(2)";
        });

        container.addEventListener('mouseleave', () => {
            img.style.transform = "scale(1)";
            img.style.transformOrigin = "center center";
        });
    }

    // ── Vista previa de foto (Probador IA) ───────────────────────────────────
    function previewPhoto(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];

        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-name').textContent = file.name;
            document.getElementById('dropzone-placeholder').style.display = 'none';
            document.getElementById('dropzone-preview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    // ── Limpiar foto ─────────────────────────────────────────────────────────
    function clearPhoto() {
        document.getElementById('user_photo').value = '';
        document.getElementById('dropzone-placeholder').style.display = 'block';
        document.getElementById('dropzone-preview').style.display = 'none';
    }

    // ── Drag & Drop ───────────────────────────────────────────────────────────
    function handleDrop(e) {
        e.preventDefault();
        const dropzone = document.getElementById('dropzone');
        dropzone.style.borderColor = 'rgba(99,102,241,.35)';
        dropzone.style.background  = 'rgba(99,102,241,.04)';

        const file = e.dataTransfer.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        const dt = new DataTransfer();
        dt.items.add(file);
        const input = document.getElementById('user_photo');
        input.files = dt.files;
        previewPhoto(input);
    }

    // ── Estado de carga al enviar ─────────────────────────────────────────────
    document.getElementById('fitting-form')?.addEventListener('submit', function() {
        const btn = document.getElementById('btn-fitting-submit');
        btn.textContent = '⏳ Enviando...';
        btn.disabled = true;
        btn.style.opacity = '.7';
    });
</script>
@endpush
@endsection
