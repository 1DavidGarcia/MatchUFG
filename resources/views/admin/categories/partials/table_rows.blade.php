{{-- admin/categories/partials/table_rows.blade.php --}}
@foreach($categories as $category)
<tr class="table-row" style="border-bottom:1px solid #2a2a2a;">
    <td style="padding:.85rem .75rem; font-weight:500; color:#f1f5f9;">{{ e($category->name) }}</td>
    <td style="padding:.85rem .75rem; font-size:.8rem; color:#64748b; font-family:monospace;">{{ $category->slug }}</td>
    <td style="padding:.85rem .75rem; color:#94a3b8;">{{ $category->parent?->name ?? '—' }}</td>
    <td style="padding:.85rem .75rem;">
        <span style="font-size:.75rem; font-weight:600; padding:3px 8px; border-radius:6px;
            {{ $category->is_active ? 'background:rgba(52,211,153,.1); color:#34d399;' : 'background:rgba(239,68,68,.1); color:#f87171;' }}">
            {{ $category->is_active ? 'Activa' : 'Inactiva' }}
        </span>
    </td>
    <td style="padding:.85rem .75rem;">
        <a href="{{ route('admin.categories.edit', $category->id) }}" style="font-size:.8rem; color:#818cf8; text-decoration:none; margin-right:.75rem;">Editar</a>
        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar?')">
            @csrf @method('DELETE')
            <button type="submit" style="font-size:.8rem; color:#f87171; background:none; border:none; cursor:pointer;">Eliminar</button>
        </form>
    </td>
</tr>
@endforeach
@if(isset($categories) && $categories->hasPages())
<tr><td colspan="5" style="padding:1rem .75rem;">
    @include('partials.pagination', ['paginator' => $categories])
</td></tr>
@endif
