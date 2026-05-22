@extends('layouts.admin')

@section('title', 'Categorías')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <h1 style="font-size:1.75rem; font-weight:700; color:#f1f5f9;">Categorías</h1>
    <a href="{{ route('admin.categories.create') }}"
       style="background:#6366f1; color:#fff; padding:.5rem 1.2rem; border-radius:10px; font-size:.875rem; font-weight:600; text-decoration:none;">
        + Nueva Categoría
    </a>
</div>

<div class="stat-card" style="overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; text-align:left;">
        <thead>
            <tr style="border-bottom:1px solid #2a2a2a;">
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Nombre</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Slug</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Padre</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Estado</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Acciones</th>
            </tr>
        </thead>
        <tbody id="data-container"
               data-defer-load="true"
               data-url="{{ route('admin.categories.index') }}">
            @for($i = 0; $i < 6; $i++)
            <tr style="border-bottom:1px solid #2a2a2a;">
                @foreach([120, 90, 80, 50, 100] as $w)
                <td style="padding:.85rem .75rem;">
                    <div class="defer-skeleton" style="height:14px; border-radius:4px; width:{{ $w }}px;"></div>
                </td>
                @endforeach
            </tr>
            @endfor
        </tbody>
    </table>
</div>
@endsection
