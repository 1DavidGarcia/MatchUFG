@extends('layouts.admin')

@section('title', 'Banners')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <h1 style="font-size:1.75rem; font-weight:700; color:#f1f5f9;">Gestión de Banners</h1>
    <a href="{{ route('admin.banners.create') }}"
       style="background:#6366f1; color:#fff; padding:.5rem 1.2rem; border-radius:10px; font-size:.875rem; font-weight:600; text-decoration:none;">
        + Nuevo Banner
    </a>
</div>

<div class="stat-card" style="overflow:hidden; padding:0;">
    <table style="width:100%; border-collapse:collapse; text-align:left;">
        <thead>
            <tr style="border-bottom:1px solid #2a2a2a; background:rgba(255,255,255,0.02);">
                <th style="padding:1rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Vista Previa</th>
                <th style="padding:1rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Título / Info</th>
                <th style="padding:1rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase; text-align:center;">Estado</th>
                <th style="padding:1rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase; text-align:center;">Posición</th>
                <th style="padding:1rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase; text-align:right;">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#2a2a2a]">
            @forelse($banners as $banner)
                <tr class="table-row">
                    <td style="padding:1rem;">
                        <img src="{{ asset('storage/' . $banner->image_path) }}"
                             alt="{{ $banner->title }}"
                             style="height:60px; width:100px; border-radius:8px; object-cover:cover; border:1px solid #2a2a2a;">
                    </td>

                    <td style="padding:1rem;">
                        <div style="font-weight:600; color:#f1f5f9;">{{ $banner->title ?? 'Sin título' }}</div>
                        <div style="font-size:.75rem; color:#64748b;">ID: #{{ $banner->id }}</div>
                    </td>

                    <td style="padding:1rem; text-align:center;">
                        <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="cursor:pointer; background:none; border:none; padding:0;">
                                @if($banner->is_active)
                                    <span style="background:rgba(52,211,153,.1); color:#34d399; padding:.25rem .6rem; border-radius:20px; font-size:.7rem; font-weight:700;">ACTIVO</span>
                                @else
                                    <span style="background:rgba(244,63,94,.1); color:#f43f5e; padding:.25rem .6rem; border-radius:20px; font-size:.7rem; font-weight:700;">INACTIVO</span>
                                @endif
                            </button>
                        </form>
                    </td>

                    <td style="padding:1rem; text-align:center;">
                        <span style="background:#2a2a2a; color:#94a3b8; padding:.25rem .75rem; border-radius:6px; font-size:.875rem;">
                            {{ $banner->position }}
                        </span>
                    </td>

                    <td style="padding:1rem; text-align:right;">
                        <div style="display:flex; justify-content:flex-end; gap:.5rem;">
                            <a href="{{ route('admin.banners.edit', $banner) }}"
                               style="padding:.4rem; background:#1e1e1e; border:1px solid #2a2a2a; border-radius:8px; color:#94a3b8; transition:all .2s;"
                               title="Editar">
                                ✏️
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST"
                                  onsubmit="return confirm('¿Eliminar este banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="padding:.4rem; background:#1e1e1e; border:1px solid #2a2a2a; border-radius:8px; color:#f43f5e; cursor:pointer;"
                                        title="Eliminar">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:3rem; text-align:center; color:#64748b; font-size:.875rem;">
                        No hay banners registrados actualmente.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($banners->hasPages())
    <div style="margin-top:1.5rem;">
        {{ $banners->links() }}
    </div>
@endif
@endsection

