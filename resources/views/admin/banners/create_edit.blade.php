@extends('layouts.admin')

@section('title', ($banner->exists ? 'Editar' : 'Nuevo') . ' Banner')

@section('content')
@php $isEditing = $banner->exists; @endphp

<div style="max-width:800px; margin:0 auto;">
    <div style="display:flex; align-items:center; gap:1rem; margin-bottom:2rem;">
        <a href="{{ route('admin.banners.index') }}" 
           style="background:#1e1e1e; border:1px solid #2a2a2a; color:#94a3b8; width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; text-decoration:none;">
            ←
        </a>
        <h1 style="font-size:1.75rem; font-weight:700; color:#f1f5f9;">
            {{ $isEditing ? 'Editar Banner' : 'Crear Nuevo Banner' }}
        </h1>
    </div>

    <div class="stat-card" style="padding:2rem;">
        <form method="POST"
              action="{{ $isEditing ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
              enctype="multipart/form-data"
              style="display:grid; gap:1.5rem;">
            @csrf
            @if($isEditing) @method('PUT') @endif

            {{-- Título --}}
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div>
                    <label style="display:block; font-size:.875rem; font-weight:500; color:#94a3b8; margin-bottom:.5rem;">Título del Banner</label>
                    <input type="text" name="title" value="{{ old('title', $banner->title) }}"
                           placeholder="Ej: Colección de Verano 2024"
                           style="width:100%; background:#121212; border:1px solid #2a2a2a; color:#f1f5f9; border-radius:10px; padding:.75rem 1rem; font-size:.95rem; outline:none; transition:border-color .2s;"
                           onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#2a2a2a'">
                    @error('title') <p style="color:#f43f5e; font-size:.75rem; mt:.4rem;">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display:block; font-size:.875rem; font-weight:500; color:#94a3b8; margin-bottom:.5rem;">Subtítulo (Opcional)</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}"
                           placeholder="Ej: 50% OFF en toda la tienda"
                           style="width:100%; background:#121212; border:1px solid #2a2a2a; color:#f1f5f9; border-radius:10px; padding:.75rem 1rem; font-size:.95rem; outline:none; transition:border-color .2s;"
                           onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#2a2a2a'">
                    @error('subtitle') <p style="color:#f43f5e; font-size:.75rem; mt:.4rem;">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Link a Producto --}}
            <div>
                <label style="display:block; font-size:.875rem; font-weight:500; color:#94a3b8; margin-bottom:.5rem;">Vincular a Producto (CTA)</label>
                <select name="product_id" style="width:100%; background:#121212; border:1px solid #2a2a2a; color:#f1f5f9; border-radius:10px; padding:.75rem 1rem; font-size:.95rem; outline:none; cursor:pointer;">
                    <option value="">Ninguno / Standalone</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $banner->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} (SKU: {{ $product->sku }})
                        </option>
                    @endforeach
                </select>
                <p style="font-size:.7rem; color:#64748b; margin-top:.4rem;">Si seleccionas un producto, el banner funcionará como un enlace directo a su página.</p>
                @error('product_id') <p style="color:#f43f5e; font-size:.75rem; mt:.4rem;">{{ $message }}</p> @enderror
            </div>

            {{-- Imagen --}}
            <div>
                <label style="display:block; font-size:.875rem; font-weight:500; color:#94a3b8; margin-bottom:.5rem;">Imagen del Banner</label>
                
                @if($isEditing && $banner->image_path)
                    <div style="position:relative; margin-bottom:1rem; border-radius:12px; overflow:hidden; border:1px solid #2a2a2a; aspect-ratio:21/9;">
                        <img src="{{ asset('storage/' . $banner->image_path) }}" 
                             style="width:100%; height:100%; object-fit:cover;">
                        <div style="position:absolute; inset:0; background:linear-gradient(to top, rgba(0,0,0,0.6), transparent); display:flex; align-items:flex-end; padding:1rem;">
                            <span style="font-size:.7rem; color:#fff; font-weight:600; opacity:0.8;">IMAGEN ACTUAL</span>
                        </div>
                    </div>
                @endif

                <div style="position:relative; background:#121212; border:2px dashed #2a2a2a; border-radius:12px; padding:2rem; text-align:center; transition:all .2s;"
                     onmouseover="this.style.borderColor='#475569'" onmouseout="this.style.borderColor='#2a2a2a'">
                    <input type="file" name="image" accept="image/*"
                           style="position:absolute; inset:0; opacity:0; cursor:pointer;">
                    <div style="color:#64748b;">
                        <span style="font-size:1.5rem; display:block; margin-bottom:.5rem;">📸</span>
                        <p style="font-size:.875rem;">Haz clic o arrastra una imagen para subir</p>
                        <p style="font-size:.75rem; margin-top:.25rem;">Recomendado: 1920x800px (JPG, PNG, WEBP)</p>
                    </div>
                </div>
                @error('image') <p style="color:#f43f5e; font-size:.75rem; mt:.4rem;">{{ $message }}</p> @enderror
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                {{-- Posición --}}
                <div>
                    <label style="display:block; font-size:.875rem; font-weight:500; color:#94a3b8; margin-bottom:.5rem;">Posición en el Grid</label>
                    <select name="position" style="width:100%; background:#121212; border:1px solid #2a2a2a; color:#f1f5f9; border-radius:10px; padding:.75rem 1rem; font-size:.95rem; outline:none; cursor:pointer;">
                        <option value="1" {{ old('position', $banner->position) == 1 ? 'selected' : '' }}>1 (Hero Principal - Grande)</option>
                        <option value="2" {{ old('position', $banner->position) == 2 ? 'selected' : '' }}>2 (Secundario Superior)</option>
                        <option value="3" {{ old('position', $banner->position) == 3 ? 'selected' : '' }}>3 (Secundario Inferior)</option>
                    </select>
                    @error('position') <p style="color:#f43f5e; font-size:.75rem; mt:.4rem;">{{ $message }}</p> @enderror
                </div>

                {{-- Estado --}}
                <div style="display:flex; align-items:flex-end;">
                    <label style="display:flex; align-items:center; gap:.75rem; cursor:pointer; background:#121212; border:1px solid #2a2a2a; padding:.75rem 1.25rem; border-radius:10px; width:100%;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))
                               style="width:1.1rem; height:1.1rem; accent-color:#6366f1;">
                        <span style="font-size:.95rem; color:#f1f5f9; font-weight:500;">Banner Activo</span>
                    </label>
                </div>
            </div>

            {{-- Botones --}}
            <div style="margin-top:1rem; padding-top:1.5rem; border-top:1px solid #2a2a2a; display:flex; justify-content:flex-end; gap:1rem;">
                <a href="{{ route('admin.banners.index') }}"
                   style="padding:.75rem 1.5rem; border-radius:10px; color:#94a3b8; font-weight:600; text-decoration:none; font-size:.9rem;">
                    Descartar
                </a>
                <button type="submit"
                        style="background:#6366f1; color:#fff; border:none; padding:.75rem 2rem; border-radius:10px; font-weight:700; cursor:pointer; font-size:.9rem; transition:all .2s;"
                        onmouseover="this.style.background='#4f46e5'" onmouseout="this.style.background='#6366f1'">
                    {{ $isEditing ? 'Guardar Cambios' : 'Crear Banner' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

