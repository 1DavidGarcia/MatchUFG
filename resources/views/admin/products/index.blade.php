@extends('layouts.admin')

@section('title', 'Productos')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <h1 style="font-size:1.75rem; font-weight:700; color:#f1f5f9;">Productos</h1>
    <a href="{{ route('admin.products.create') }}"
       style="background:#6366f1; color:#fff; padding:.5rem 1.2rem; border-radius:10px; font-size:.875rem; font-weight:600; text-decoration:none;">
        + Nuevo Producto
    </a>
</div>

<div class="stat-card" style="overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; text-align:left;">
        <thead>
            <tr style="border-bottom:1px solid #2a2a2a;">
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">SKU</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Imagen</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Nombre</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Categoría</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Precio</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Stock</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Acciones</th>
            </tr>
        </thead>
        {{-- ── CUERPO DIFERIDO (AJAX) ─────────────────────────────────────── --}}
        <tbody id="data-container"
               data-defer-load="true"
               data-url="{{ route('admin.products.index') }}">
            {{-- Skeleton rows --}}
            @for($i = 0; $i < 8; $i++)
            <tr style="border-bottom:1px solid #2a2a2a;">
                @for($j = 0; $j < 7; $j++)
                <td style="padding:.85rem .75rem;">
                    <div class="defer-skeleton" style="height:14px; border-radius:4px; width:{{ [60,44,120,80,50,40,80][$j] }}px;"></div>
                </td>
                @endfor
            </tr>
            @endfor
        </tbody>
    </table>
</div>
@endsection
