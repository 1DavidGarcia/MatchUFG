{{-- Partial: admin/products/partials/table_rows.blade.php
     Devuelto por Admin\ProductController@index en peticiones AJAX
--}}
@if($products->isEmpty())
    <tr>
        <td colspan="7" style="padding:3rem; text-align:center; color:#64748b;">
            No hay productos registrados.
            <a href="{{ route('admin.products.create') }}" style="color:#818cf8; margin-left:.5rem;">Crear el primero →</a>
        </td>
    </tr>
@else
    @foreach($products as $product)
    <tr class="table-row" style="border-bottom:1px solid #2a2a2a; transition:background .15s;">
        <td style="padding:.85rem .75rem; font-size:.8rem; color:#64748b;">{{ $product->sku }}</td>
        <td style="padding:.85rem .75rem;">
            @if($product->main_image_path)
                <img src="{{ Storage::url($product->main_image_path) }}"
                     style="width:44px; height:44px; object-fit:cover; border-radius:8px; border:1px solid #2a2a2a;">
            @else
                <div style="width:44px; height:44px; background:#2a2a2a; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#475569;">?</div>
            @endif
        </td>
        <td style="padding:.85rem .75rem; font-weight:500; color:#f1f5f9;">{{ e($product->name) }}</td>
        <td style="padding:.85rem .75rem; color:#94a3b8;">{{ $product->category?->name ?? '—' }}</td>
        <td style="padding:.85rem .75rem; font-weight:600; color:#f1f5f9;">${{ number_format($product->price, 2) }}</td>
        <td style="padding:.85rem .75rem;">
            <span style="font-size:.75rem; font-weight:600; padding:3px 8px; border-radius:6px;
                {{ $product->stock === 0 ? 'background:rgba(239,68,68,.15); color:#f87171;' : ($product->stock <= 5 ? 'background:rgba(251,191,36,.15); color:#fbbf24;' : 'background:rgba(52,211,153,.1); color:#34d399;') }}">
                {{ $product->stock }} uds.
            </span>
        </td>
        <td style="padding:.85rem .75rem;">
            <div style="display:flex; gap:.75rem; align-items:center;">
                <a href="{{ route('admin.products.edit', $product->id) }}"
                   style="font-size:.8rem; color:#818cf8; text-decoration:none;">Editar</a>
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                      onsubmit="return confirm('¿Eliminar «{{ e($product->name) }}»? Esta acción no se puede deshacer.')">
                    @csrf @method('DELETE')
                    <button type="submit" style="font-size:.8rem; color:#f87171; background:none; border:none; cursor:pointer; padding:0;">Eliminar</button>
                </form>
            </div>
        </td>
    </tr>
    @endforeach

    {{-- Fila de paginación --}}
    @if($products->hasPages())
    <tr>
        <td colspan="7" style="padding:1.25rem .75rem;">
            <div style="display:flex; gap:.5rem; flex-wrap:wrap; align-items:center;">
                @if(!$products->onFirstPage())
                    <a href="{{ $products->previousPageUrl() }}" data-paginate-link
                       style="padding:.4rem .8rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:8px; font-size:.8rem; text-decoration:none;">‹</a>
                @endif
                @foreach($products->getUrlRange(max(1,$products->currentPage()-2), min($products->lastPage(),$products->currentPage()+2)) as $page => $url)
                    @if($page == $products->currentPage())
                        <span style="padding:.4rem .8rem; background:#6366f1; color:#fff; border-radius:8px; font-size:.8rem; font-weight:600;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" data-paginate-link
                           style="padding:.4rem .8rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:8px; font-size:.8rem; text-decoration:none;">{{ $page }}</a>
                    @endif
                @endforeach
                @if($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" data-paginate-link
                       style="padding:.4rem .8rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:8px; font-size:.8rem; text-decoration:none;">›</a>
                @endif
                <span style="font-size:.75rem; color:#475569; margin-left:.5rem;">
                    Página {{ $products->currentPage() }} de {{ $products->lastPage() }}
                </span>
            </div>
        </td>
    </tr>
    @endif
@endif
