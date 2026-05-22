@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
<div style="margin-bottom:2rem;">
    <h1 style="font-size:1.75rem; font-weight:700; color:#f1f5f9;">Usuarios Registrados</h1>
</div>

<div class="stat-card" style="overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; text-align:left;">
        <thead>
            <tr style="border-bottom:1px solid #2a2a2a;">
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Avatar</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Nombre</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Email</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Rol</th>
                <th style="padding:.75rem; font-size:.75rem; color:#64748b; font-weight:600; text-transform:uppercase;">Registro</th>
            </tr>
        </thead>
        <tbody id="data-container"
               data-defer-load="true"
               data-url="{{ route('admin.users.index') }}">
            @for($i = 0; $i < 6; $i++)
            <tr style="border-bottom:1px solid #2a2a2a;">
                <td style="padding:.85rem .75rem;"><div class="defer-skeleton" style="width:36px; height:36px; border-radius:50%;"></div></td>
                @foreach([110, 160, 60, 70] as $w)
                <td style="padding:.85rem .75rem;"><div class="defer-skeleton" style="height:14px; border-radius:4px; width:{{ $w }}px;"></div></td>
                @endforeach
            </tr>
            @endfor
        </tbody>
    </table>
</div>
@endsection
