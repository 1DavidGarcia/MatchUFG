@extends('layouts.app')

@section('title', 'Catálogo')
@section('meta_description', 'Explora nuestra colección y pruébate la ropa con IA.')

@section('content')

{{-- Banners / Hero Section --}}
@forelse($banners as $banner)
    @if($banner->position === 1)
        <section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden mb-12 rounded-3xl mx-4 lg:mx-8">
            <img src="{{ asset('storage/' . $banner->image_path) }}"
                 alt="{{ $banner->title }}"
                 class="absolute inset-0 h-full w-full object-cover object-center scale-105 transform hover:scale-100 transition-transform duration-700">

            <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]"></div>

            <div class="relative z-10 text-center px-6 max-w-4xl">
                @if($banner->title)
                    <h1 class="text-5xl md:text-7xl font-black text-white mb-4 drop-shadow-2xl tracking-tight">
                        {{ $banner->title }}
                    </h1>
                @endif
                
                @if($banner->subtitle)
                    <p class="text-lg md:text-2xl font-light text-slate-200 mb-8 max-w-2xl mx-auto drop-shadow-lg">
                        {{ $banner->subtitle }}
                    </p>
                @endif

                <div class="flex flex-wrap justify-center gap-4">
                    @if($banner->product_id)
                        <a href="{{ route('products.show', $banner->product->slug) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-10 rounded-full transition-all hover:scale-105 shadow-xl shadow-indigo-500/30">
                            Ver Producto
                        </a>
                    @else
                        <a href="#data-container" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-10 rounded-full transition-all hover:scale-105 shadow-xl shadow-indigo-500/30">
                            Explorar Catálogo
                        </a>
                    @endif
                    
                    @auth
                    <a href="{{ route('account.fittings') }}" class="bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/30 font-bold py-4 px-10 rounded-full transition-all">
                        Mi Probador IA
                    </a>
                    @endauth
                </div>
            </div>
            
            {{-- Decorative element --}}
            <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-black/20 to-transparent"></div>
        </section>
    @endif
@empty
    <section class="text-center py-24 mb-12 rounded-3xl mx-4 lg:mx-8 bg-slate-900 border border-slate-800">
        <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">Match E-commerce</h1>
        <p class="text-slate-400 text-xl">Tu estilo, potenciado por Inteligencia Artificial.</p>
    </section>
@endforelse

{{-- Secondary Banners Grid --}}
@if($banners->whereIn('position', [2, 3])->isNotEmpty())
    <div class="mx-auto grid max-w-7xl gap-6 px-4 mb-12 lg:grid-cols-2 lg:px-8">
        @foreach($banners->whereIn('position', [2, 3]) as $banner)
            <a href="{{ $banner->product_id ? route('products.show', $banner->product->slug) : '#' }}" 
               class="relative min-h-[300px] overflow-hidden rounded-2xl group cursor-pointer shadow-lg hover:shadow-2xl transition-all">
                <img src="{{ asset('storage/' . $banner->image_path) }}"
                     alt="{{ $banner->title }}"
                     class="absolute inset-0 h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/30 group-hover:bg-black/50 transition-colors"></div>
                <div class="relative flex h-full flex-col justify-end p-8">
                    @if($banner->title)
                        <h2 class="text-3xl font-bold text-white tracking-wide mb-2">{{ $banner->title }}</h2>
                    @endif
                    @if($banner->subtitle)
                        <p class="text-sm md:text-base font-light text-gray-200">{{ $banner->subtitle }}</p>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
@endif




{{-- Filtros --}}
<div style="max-width:1280px; margin:0 auto 2rem; padding:0 1.5rem;">
    <form method="GET" action="{{ route('products.index') }}" id="filter-form"
          style="display:flex; flex-wrap:wrap; gap:.75rem; align-items:flex-end; padding:1.25rem; border-radius:16px; background:#1e1e1e; border:1px solid #2a2a2a;">

        <div style="flex:1; min-width:200px;">
            <label style="display:block; font-size:.75rem; color:#64748b; margin-bottom:.3rem;">Buscar</label>
            <input type="text" name="search" id="search" value="{{ $filters['search'] ?? '' }}"
                   placeholder="Nombre, SKU..."
                   style="width:100%; background:#121212; border:1px solid #2a2a2a; color:#f1f5f9; border-radius:10px; padding:.6rem 1rem; font-size:.875rem; outline:none;">
        </div>

        <div style="min-width:180px;">
            <label style="display:block; font-size:.75rem; color:#64748b; margin-bottom:.3rem;">Categoría</label>
            <select name="category_id" style="width:100%; background:#121212; border:1px solid #2a2a2a; color:#f1f5f9; border-radius:10px; padding:.6rem 1rem; font-size:.875rem; outline:none;" onchange="this.form.submit()">
                <option value="">Todas</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" style="padding:.6rem 1.5rem; background:#6366f1; color:#fff; border:none; border-radius:10px; font-size:.875rem; font-weight:600; cursor:pointer;">
            Aplicar
        </button>
        @if(array_filter($filters ?? []))
            <a href="{{ route('products.index') }}" style="padding:.6rem 1rem; color:#64748b; font-size:.875rem; text-decoration:none;">Limpiar ✕</a>
        @endif
    </form>
</div>

{{-- ── CONTENEDOR DIFERIDO ── el JS hace el fetch y reemplaza esto ──────────── --}}
<div style="max-width:1280px; margin:0 auto 5rem; padding:0 1.5rem;">
    <div id="data-container"
         data-defer-load="true"
         data-url="{{ route('products.index', $filters ?? []) }}">

        {{-- Skeleton mientras carga --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(240px,1fr)); gap:1.25rem;">
            @for($i = 0; $i < 8; $i++)
            <div class="defer-skeleton" style="border-radius:14px; overflow:hidden;">
                <div style="aspect-ratio:3/4;"></div>
                <div style="padding:1rem;">
                    <div class="defer-skeleton" style="height:12px; width:60%; border-radius:4px; margin-bottom:.5rem;"></div>
                    <div class="defer-skeleton" style="height:16px; width:85%; border-radius:4px; margin-bottom:.75rem;"></div>
                    <div class="defer-skeleton" style="height:14px; width:40%; border-radius:4px;"></div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Debounce en el buscador: envía 400ms después de dejar de escribir
    let t;
    document.getElementById('search').addEventListener('input', function() {
        clearTimeout(t);
        t = setTimeout(() => document.getElementById('filter-form').submit(), 400);
    });
</script>
@endpush
@endsection
