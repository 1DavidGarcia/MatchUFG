{{-- Partial: products/partials/grid.blade.php
     Devuelto por ProductController@index cuando $request->ajax()
     También usado en carga inicial para consistencia.
--}}

@if($products->isEmpty())
    <div style="text-align:center; padding:4rem 2rem; background:#1e1e1e; border-radius:16px; border:1px solid #2a2a2a;">
        <div style="font-size:3.5rem; margin-bottom:1rem;">🔍</div>
        <h2 style="font-size:1.25rem; font-weight:600; color:#f1f5f9;">Sin resultados</h2>
        <p style="color:#64748b; margin-top:.5rem;">Intenta con otros filtros.</p>
        <a href="{{ route('products.index') }}" style="margin-top:1rem; display:inline-block; color:#818cf8;">Ver todo el catálogo →</a>
    </div>
@else
    {{-- Contador --}}
    <p style="font-size:.875rem; color:#64748b; margin-bottom:1.25rem;">
        <span style="color:#f1f5f9; font-weight:500;">{{ $products->total() }}</span>
        producto{{ $products->total() !== 1 ? 's' : '' }} encontrado{{ $products->total() !== 1 ? 's' : '' }}
    </p>

    {{-- Grid de productos --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($products as $product)
        <article id="product-card-{{ $product->id }}"
                 class="group relative bg-[#1e1e1e] border border-[#2a2a2a] rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-indigo-500/10 hover:border-indigo-500/30">

            {{-- Imagen con Aspect Ratio --}}
            <div class="aspect-[3/4] bg-[#161616] overflow-hidden relative">
                @if($product->main_image_path)
                    <img src="{{ Storage::url($product->main_image_path) }}"
                         alt="{{ e($product->name) }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                         loading="lazy">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-slate-900">
                        <span class="text-5xl opacity-20 group-hover:scale-110 transition-transform">👗</span>
                    </div>
                @endif
                
                {{-- Badge de Categoría y Descuento Flotante --}}
                <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                    <span class="bg-black/40 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full border border-white/10 uppercase tracking-widest">
                        {{ $product->category?->name ?? 'Match' }}
                    </span>
                    @if($product->discount_percentage > 0)
                        <span class="bg-rose-500 text-white text-[10px] font-black px-3 py-1 rounded-full shadow-lg shadow-rose-500/50 uppercase tracking-widest animate-pulse">
                            -{{ $product->discount_percentage }}%
                        </span>
                    @endif
                    @if($product->is_featured)
                        <span class="bg-indigo-600 text-white text-[10px] font-black px-3 py-1 rounded-full shadow-lg shadow-indigo-500/50 uppercase tracking-widest">
                            Destacado
                        </span>
                    @endif
                </div>

                {{-- Overlay de Acciones Rápidas (Solo Hover) --}}
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                    <a href="{{ route('products.show', $product->slug) }}" 
                       class="bg-white text-black p-3 rounded-full hover:scale-110 transition-transform shadow-xl" title="Ver detalle">
                        👁️
                    </a>
                </div>
            </div>

            {{-- Información --}}
            <div class="p-6">
                <h2 class="font-bold text-white text-lg mb-2 line-clamp-1 group-hover:text-indigo-400 transition-colors">
                    {{ e($product->name) }}
                </h2>
                
                <div class="flex items-end justify-between gap-2">
                    <div class="flex flex-col">
                        @if($product->discount_percentage > 0)
                            <span class="text-xs text-slate-500 line-through mb-0.5">${{ number_format((float)$product->price, 2) }}</span>
                            <span class="text-2xl font-black text-indigo-400 tracking-tight">${{ number_format((float)$product->final_price, 2) }}</span>
                        @else
                            <span class="text-2xl font-black text-white tracking-tight">${{ number_format((float)$product->price, 2) }}</span>
                        @endif
                    </div>

                    @if($product->discount_percentage > 0)
                        <span class="bg-rose-500/10 text-rose-400 text-[10px] font-bold px-2 py-1 rounded border border-rose-500/20">
                            OFERTA
                        </span>
                    @endif
                </div>


                <a href="{{ route('products.show', $product->slug) }}"
                   class="mt-6 w-full flex items-center justify-center gap-2 py-3 bg-slate-900 border border-slate-800 text-slate-300 rounded-xl font-bold text-sm hover:bg-indigo-600 hover:text-white hover:border-indigo-500 transition-all active:scale-95">
                    <span>✨</span> Probador Virtual
                </a>
            </div>
        </article>
        @endforeach
    </div>


    {{-- Paginación --}}
    @if($products->hasPages())
        <div style="display:flex; justify-content:center; gap:.5rem; flex-wrap:wrap; margin-top:2.5rem;">
            @if(!$products->onFirstPage())
                <a href="{{ $products->previousPageUrl() }}"
                   data-paginate-link
                   style="padding:.5rem .9rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:10px; font-size:.875rem; text-decoration:none; transition:color .2s;">‹</a>
            @endif

            @foreach($products->getUrlRange(max(1,$products->currentPage()-2), min($products->lastPage(),$products->currentPage()+2)) as $page => $url)
                @if($page == $products->currentPage())
                    <span style="padding:.5rem .9rem; background:#6366f1; color:#fff; border-radius:10px; font-size:.875rem; font-weight:600;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}"
                       data-paginate-link
                       style="padding:.5rem .9rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:10px; font-size:.875rem; text-decoration:none; transition:color .2s;">{{ $page }}</a>
                @endif
            @endforeach

            @if($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}"
                   data-paginate-link
                   style="padding:.5rem .9rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:10px; font-size:.875rem; text-decoration:none; transition:color .2s;">›</a>
            @endif
        </div>
    @endif
@endif
