{{-- admin/users/partials/table_rows.blade.php --}}
@foreach($users as $user)
<tr class="table-row" style="border-bottom:1px solid #2a2a2a;">
    <td style="padding:.85rem .75rem;">
        <div style="width:36px; height:36px; background:rgba(99,102,241,.15); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:600; color:#818cf8; font-size:.85rem;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
    </td>
    <td style="padding:.85rem .75rem; font-weight:500; color:#f1f5f9;">{{ e($user->name) }}</td>
    <td style="padding:.85rem .75rem; color:#94a3b8;">{{ $user->email }}</td>
    <td style="padding:.85rem .75rem;">
        <span style="font-size:.75rem; font-weight:600; padding:3px 8px; border-radius:6px;
            {{ $user->role?->slug === 'admin' ? 'background:rgba(99,102,241,.15); color:#818cf8;' : 'background:rgba(148,163,184,.1); color:#94a3b8;' }}">
            {{ $user->role?->name ?? 'Sin rol' }}
        </span>
    </td>
    <td style="padding:.85rem .75rem; font-size:.8rem; color:#64748b;">{{ $user->created_at->format('d/m/Y') }}</td>
</tr>
@endforeach
@if($users->hasPages())
<tr><td colspan="5" style="padding:1rem .75rem;">
    <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
        @if(!$users->onFirstPage())
            <a href="{{ $users->previousPageUrl() }}" data-paginate-link style="padding:.4rem .8rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:8px; font-size:.8rem; text-decoration:none;">‹</a>
        @endif
        @foreach($users->getUrlRange(max(1,$users->currentPage()-2), min($users->lastPage(),$users->currentPage()+2)) as $page => $url)
            @if($page == $users->currentPage())
                <span style="padding:.4rem .8rem; background:#6366f1; color:#fff; border-radius:8px; font-size:.8rem; font-weight:600;">{{ $page }}</span>
            @else
                <a href="{{ $url }}" data-paginate-link style="padding:.4rem .8rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:8px; font-size:.8rem; text-decoration:none;">{{ $page }}</a>
            @endif
        @endforeach
        @if($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}" data-paginate-link style="padding:.4rem .8rem; border:1px solid #2a2a2a; color:#94a3b8; border-radius:8px; font-size:.8rem; text-decoration:none;">›</a>
        @endif
    </div>
</td></tr>
@endif
